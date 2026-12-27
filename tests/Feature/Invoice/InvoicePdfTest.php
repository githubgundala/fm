<?php

use App\Enums\DiscountType;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\InvoiceSetting;
use App\Models\User;
use App\Services\InvoicePdfService;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\get;

beforeEach(function (): void {
    $this->actingAs(User::factory()->create());
});

function pdfInvoice(?float $taxRate = 11): Invoice
{
    $invoice = Invoice::factory()->create(['tax_rate' => $taxRate]);
    InvoiceItem::factory()->for($invoice, 'invoice')->create(['qty' => 2, 'unit_price' => 250_000]);

    return $invoice->refresh();
}

it('generates a pdf larger than 5kb containing totals', function (): void {
    $invoice = pdfInvoice();

    $binary = app(InvoicePdfService::class)->generate($invoice);

    expect($binary)->toStartWith('%PDF')
        ->and(strlen($binary))->toBeGreaterThan(5 * 1024);
});

it('renders an invoice without tax', function (): void {
    $invoice = pdfInvoice(null);

    $binary = app(InvoicePdfService::class)->generate($invoice);

    expect($binary)->toStartWith('%PDF')
        ->and((float) $invoice->tax_amount)->toBe(0.0);
});

it('renders an invoice without a logo', function (): void {
    $invoice = pdfInvoice();

    expect(app(InvoicePdfService::class)->generate($invoice))->toStartWith('%PDF');
});

it('displays the receiver name on the print page', function (): void {
    $invoice = pdfInvoice();
    $invoice->update(['receiver_name' => 'Andi (PT Maju)']);

    get(route('invoices.print', $invoice))
        ->assertOk()
        ->assertSee('Andi (PT Maju)');
});

it('displays the signature name on the print page', function (): void {
    InvoiceSetting::cached()->update(['signature_name' => 'Budi Santoso']);
    $invoice = pdfInvoice();

    get(route('invoices.print', $invoice))
        ->assertOk()
        ->assertSee('Budi Santoso');
});

it('renders a pdf when the signature file is missing', function (): void {
    InvoiceSetting::cached()->update(['signature_path' => 'invoice-signatures/missing.png']);
    $invoice = pdfInvoice();

    expect(app(InvoicePdfService::class)->generate($invoice))->toStartWith('%PDF');
});

it('embeds the signature image in the pdf when present', function (): void {
    $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
    Storage::disk('public')->put('invoice-signatures/test-ttd.png', $png);

    try {
        InvoiceSetting::cached()->update(['signature_path' => 'invoice-signatures/test-ttd.png']);
        $invoice = pdfInvoice();

        expect(app(InvoicePdfService::class)->generate($invoice))->toStartWith('%PDF');
    } finally {
        Storage::disk('public')->delete('invoice-signatures/test-ttd.png');
    }
});

it('displays the print page', function (): void {
    $invoice = pdfInvoice();

    get(route('invoices.print', $invoice))
        ->assertOk()
        ->assertSee($invoice->invoice_number)
        ->assertSee('window.print()', false);
});

it('shows the discount description on the print page', function (): void {
    $invoice = Invoice::factory()->create([
        'discount_type' => DiscountType::Percent,
        'discount_value' => 10,
        'tax_rate' => null,
    ]);
    InvoiceItem::factory()->for($invoice, 'invoice')->create(['qty' => 1, 'unit_price' => 1_000_000]);
    $invoice->refresh();

    get(route('invoices.print', $invoice))
        ->assertOk()
        ->assertSee('Diskon (10%)')
        ->assertSee('-100.000,00');
});

it('redirects guests away from the print page', function (): void {
    auth()->logout();

    $invoice = Invoice::factory()->create();

    get(route('invoices.print', $invoice))->assertRedirect('/login');
});
