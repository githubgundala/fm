<?php

namespace App\Filament\Resources\QuotationTemplates\Pages;

use App\Filament\Resources\QuotationTemplates\QuotationTemplateResource;
use App\Models\QuotationTemplate;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditQuotationTemplate extends EditRecord
{
    protected static string $resource = QuotationTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make()
                ->disabled(fn (QuotationTemplate $record): bool => $record->isUsedByQuotations())
                ->tooltip(fn (QuotationTemplate $record): ?string => $record->isUsedByQuotations()
                    ? 'Template sedang dipakai quotation. Nonaktifkan saja.'
                    : null),
        ];
    }
}
