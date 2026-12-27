<?php

use App\Filament\Resources\Quotations\Pages\CreateQuotation;
use App\Filament\Resources\Quotations\Pages\EditQuotation;
use App\Filament\Resources\QuotationTemplates\Pages\CreateQuotationTemplate;
use App\Filament\Resources\QuotationTemplates\Pages\EditQuotationTemplate;
use App\Filament\Resources\QuotationTemplates\Pages\ListQuotationTemplates;
use App\Filament\Resources\QuotationTemplates\QuotationTemplateResource;
use App\Models\Quotation;
use App\Models\QuotationTemplate;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Filament\Actions\Testing\TestAction;
use Filament\Forms\Components\Select;
use Spatie\Permission\PermissionRegistrar;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\get;
use function Pest\Livewire\livewire;

beforeEach(function (): void {
    $this->seed(RoleSeeder::class);
    app(PermissionRegistrar::class)->forgetCachedPermissions();
});

function templateRoleUser(string $role): User
{
    return tap(User::factory()->create(), fn (User $user) => $user->assignRole($role));
}

it('lets super admin create and update a template', function (): void {
    $this->actingAs(superAdmin());

    livewire(CreateQuotationTemplate::class)
        ->fillForm([
            'name' => 'Template Mobile App',
            'project_type' => 'Aplikasi Mobile',
            'default_title' => 'Penawaran Mobile App',
            'default_summary' => 'Ringkasan pekerjaan mobile app.',
            'default_scope' => [
                'scope-a' => ['item' => 'Scope A'],
                'scope-b' => ['item' => 'Scope B'],
            ],
            'default_terms' => 'Harga belum termasuk PPN.',
            'default_exclusions' => 'Hosting bulanan.',
            'default_notes' => 'Harga all-in.',
            'default_validity_days' => 14,
            'default_tax_rate' => 11,
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertNotified();

    $template = QuotationTemplate::where('name', 'Template Mobile App')->firstOrFail();

    expect($template->project_type)->toBe('Aplikasi Mobile')
        ->and($template->default_scope)->toBe(['Scope A', 'Scope B'])
        ->and($template->default_validity_days)->toBe(14)
        ->and((float) $template->default_tax_rate)->toBe(11.0)
        ->and($template->is_active)->toBeTrue();

    livewire(EditQuotationTemplate::class, ['record' => $template->getKey()])
        ->fillForm([
            'name' => 'Template Mobile App Revisi',
            'is_active' => false,
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    expect($template->refresh()->name)->toBe('Template Mobile App Revisi')
        ->and($template->is_active)->toBeFalse();
});

it('validates template form fields', function (): void {
    $this->actingAs(superAdmin());

    livewire(CreateQuotationTemplate::class)
        ->fillForm([
            'name' => null,
            'default_validity_days' => 0,
            'default_tax_rate' => 150,
        ])
        ->call('create')
        ->assertHasFormErrors([
            'name' => 'required',
            'default_validity_days',
            'default_tax_rate',
        ]);
});

it('does not allow deleting a template that is used by a quotation', function (): void {
    $this->actingAs(superAdmin());

    $usedTemplate = QuotationTemplate::factory()->create();
    Quotation::factory()->create(['template_id' => $usedTemplate->getKey()]);
    $unusedTemplate = QuotationTemplate::factory()->create();

    livewire(ListQuotationTemplates::class)
        ->assertCanSeeTableRecords([$usedTemplate, $unusedTemplate])
        ->assertActionDisabled(TestAction::make('delete')->table($usedTemplate))
        ->assertActionEnabled(TestAction::make('delete')->table($unusedTemplate))
        ->callAction(TestAction::make('delete')->table($unusedTemplate));

    assertDatabaseMissing(QuotationTemplate::class, ['id' => $unusedTemplate->getKey()]);
    assertDatabaseHas(QuotationTemplate::class, ['id' => $usedTemplate->getKey()]);

    livewire(EditQuotationTemplate::class, ['record' => $usedTemplate->getKey()])
        ->assertActionDisabled('delete');
});

it('shows only active templates as options in the quotation form', function (): void {
    $this->actingAs(superAdmin());

    $activeTemplate = QuotationTemplate::factory()->create(['is_active' => true]);
    $inactiveTemplate = QuotationTemplate::factory()->create(['is_active' => false]);

    livewire(CreateQuotation::class)
        ->assertFormFieldExists('template_id', function (Select $field) use ($activeTemplate, $inactiveTemplate): bool {
            $options = $field->getOptions();

            return array_key_exists($activeTemplate->getKey(), $options)
                && ! array_key_exists($inactiveTemplate->getKey(), $options);
        });
});

it('keeps the currently attached inactive template selectable when editing a quotation', function (): void {
    $this->actingAs(superAdmin());

    $inactiveTemplate = QuotationTemplate::factory()->create(['is_active' => false]);
    $quotation = Quotation::factory()->create(['template_id' => $inactiveTemplate->getKey()]);

    livewire(EditQuotation::class, ['record' => $quotation->getKey()])
        ->assertFormFieldExists('template_id', function (Select $field) use ($inactiveTemplate): bool {
            return array_key_exists($inactiveTemplate->getKey(), $field->getOptions());
        });
});

it('lets viewers view templates but not manage them', function (): void {
    $template = QuotationTemplate::factory()->create();

    $this->actingAs(templateRoleUser('viewer'));

    get(QuotationTemplateResource::getUrl('index'))->assertOk();
    get(QuotationTemplateResource::getUrl('view', ['record' => $template]))->assertOk();
    get(QuotationTemplateResource::getUrl('create'))->assertForbidden();
    get(QuotationTemplateResource::getUrl('edit', ['record' => $template]))->assertForbidden();
});

it('lets staff create and edit templates', function (): void {
    $template = QuotationTemplate::factory()->create();

    $this->actingAs(templateRoleUser('staff'));

    get(QuotationTemplateResource::getUrl('create'))->assertOk();
    get(QuotationTemplateResource::getUrl('edit', ['record' => $template]))->assertOk();
});
