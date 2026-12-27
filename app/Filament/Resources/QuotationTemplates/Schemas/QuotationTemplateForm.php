<?php

namespace App\Filament\Resources\QuotationTemplates\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class QuotationTemplateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Informasi Template')
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Template')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('project_type')
                            ->label('Jenis Proyek')
                            ->placeholder('cth. Aplikasi Web Internal — Phase 1 (MVP)')
                            ->maxLength(255),
                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('Default Konten Penawaran')
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('default_title')
                            ->label('Judul Penawaran')
                            ->placeholder('cth. Sistem ERP — Procure-to-Pay & Order-to-Cash')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Textarea::make('default_summary')
                            ->label('Ringkasan Proyek')
                            ->rows(4)
                            ->columnSpanFull(),
                        Repeater::make('default_scope')
                            ->label('Ruang Lingkup (Scope)')
                            ->simple(
                                TextInput::make('item')
                                    ->placeholder('cth. Modul Purchasing')
                                    ->maxLength(255),
                            )
                            ->defaultItems(0)
                            ->reorderable()
                            ->columnSpanFull(),
                        Textarea::make('default_terms')
                            ->label('Syarat & Ketentuan')
                            ->columnSpanFull(),
                        Textarea::make('default_exclusions')
                            ->label('Yang Tidak Termasuk')
                            ->columnSpanFull(),
                        Textarea::make('default_notes')
                            ->label('Catatan')
                            ->columnSpanFull(),
                    ]),
                Section::make('Default Perhitungan')
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('default_validity_days')
                            ->label('Masa Berlaku (hari)')
                            ->numeric()
                            ->integer()
                            ->required()
                            ->minValue(1)
                            ->default(3),
                        TextInput::make('default_tax_rate')
                            ->label('Pajak Default')
                            ->numeric()
                            ->nullable()
                            ->minValue(0)
                            ->maxValue(100)
                            ->suffix('%')
                            ->default(11),
                    ])
                    ->columns(2),
            ]);
    }
}
