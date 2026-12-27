<?php

namespace App\Filament\Resources\QuotationTemplates\Tables;

use App\Models\QuotationTemplate;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class QuotationTemplatesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Template')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('project_type')
                    ->label('Jenis Proyek')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('default_validity_days')
                    ->label('Masa Berlaku')
                    ->suffix(' hari')
                    ->sortable(),
                TextColumn::make('default_tax_rate')
                    ->label('Pajak Default')
                    ->suffix('%')
                    ->placeholder('-')
                    ->sortable(),
                TextColumn::make('quotations_count')
                    ->label('Quotation')
                    ->counts('quotations')
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Aktif'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()
                    ->disabled(fn (QuotationTemplate $record): bool => $record->isUsedByQuotations())
                    ->tooltip(fn (QuotationTemplate $record): ?string => $record->isUsedByQuotations()
                        ? 'Template sedang dipakai quotation. Nonaktifkan saja.'
                        : null),
            ]);
    }
}
