<?php

namespace App\Filament\Resources\QuotationTemplates\Schemas;

use App\Models\QuotationTemplate;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class QuotationTemplateInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Informasi Template')
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nama Template'),
                        TextEntry::make('project_type')
                            ->label('Jenis Proyek')
                            ->placeholder('-'),
                        IconEntry::make('is_active')
                            ->label('Aktif')
                            ->boolean(),
                        TextEntry::make('quotations_count')
                            ->label('Jumlah Quotation')
                            ->state(fn (QuotationTemplate $record): int => $record->quotations()->count()),
                    ])
                    ->columns(2),
                Section::make('Default Konten Penawaran')
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('default_title')
                            ->label('Judul Penawaran')
                            ->placeholder('-')
                            ->columnSpanFull(),
                        TextEntry::make('default_summary')
                            ->label('Ringkasan Proyek')
                            ->placeholder('-')
                            ->columnSpanFull(),
                        TextEntry::make('default_scope')
                            ->label('Ruang Lingkup (Scope)')
                            ->listWithLineBreaks()
                            ->bulleted()
                            ->placeholder('-')
                            ->columnSpanFull(),
                        TextEntry::make('default_terms')
                            ->label('Syarat & Ketentuan')
                            ->placeholder('-')
                            ->columnSpanFull(),
                        TextEntry::make('default_exclusions')
                            ->label('Yang Tidak Termasuk')
                            ->placeholder('-')
                            ->columnSpanFull(),
                        TextEntry::make('default_notes')
                            ->label('Catatan')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ]),
                Section::make('Default Perhitungan')
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('default_validity_days')
                            ->label('Masa Berlaku')
                            ->suffix(' hari'),
                        TextEntry::make('default_tax_rate')
                            ->label('Pajak Default')
                            ->suffix('%')
                            ->placeholder('-'),
                    ])
                    ->columns(2),
            ]);
    }
}
