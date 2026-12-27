<?php

namespace App\Filament\Resources\QuotationTemplates;

use App\Filament\Resources\QuotationTemplates\Pages\CreateQuotationTemplate;
use App\Filament\Resources\QuotationTemplates\Pages\EditQuotationTemplate;
use App\Filament\Resources\QuotationTemplates\Pages\ListQuotationTemplates;
use App\Filament\Resources\QuotationTemplates\Pages\ViewQuotationTemplate;
use App\Filament\Resources\QuotationTemplates\Schemas\QuotationTemplateForm;
use App\Filament\Resources\QuotationTemplates\Schemas\QuotationTemplateInfolist;
use App\Filament\Resources\QuotationTemplates\Tables\QuotationTemplatesTable;
use App\Models\QuotationTemplate;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class QuotationTemplateResource extends Resource
{
    protected static ?string $model = QuotationTemplate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $navigationLabel = 'Template Quotation';

    protected static string|UnitEnum|null $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return QuotationTemplateForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return QuotationTemplateInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return QuotationTemplatesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListQuotationTemplates::route('/'),
            'create' => CreateQuotationTemplate::route('/create'),
            'view' => ViewQuotationTemplate::route('/{record}'),
            'edit' => EditQuotationTemplate::route('/{record}/edit'),
        ];
    }
}
