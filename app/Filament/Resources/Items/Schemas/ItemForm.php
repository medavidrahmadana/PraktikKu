<?php

namespace App\Filament\Resources\Items\Schemas;

use App\Models\Item;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class ItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama barang')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('sku')
                    ->label('Kode barang / SKU')
                    ->unique(ignoreRecord: true)
                    ->maxLength(50),
                TextInput::make('category')
                    ->label('Kategori')
                    ->placeholder('Obat, alat, perlengkapan'),
                Select::make('unit')
                    ->label('Satuan')
                    ->required()
                    ->default('pcs')
                    ->live()
                    ->options([
                        'pcs' => 'Pcs',
                        'lembar' => 'Lembar',
                        'botol' => 'Botol',
                        'kotak' => 'Kotak',
                    ]),
                TextInput::make('purchase_price')
                    ->label('Harga beli')
                    ->numeric()
                    ->prefix('Rp')
                    ->default(0),
                TextInput::make('selling_price')
                    ->label('Harga Jual (pcs)')
                    ->numeric()
                    ->prefix('Rp')
                    ->default(0),
                TextInput::make('stock')
                    ->label(fn (string $operation): string => $operation === 'create' ? 'Stok (satuan)' : 'Stok total (pcs)')
                    ->helperText(fn (string $operation): string => $operation === 'create'
                        ? 'Contoh 1 lembar × 10 pcs = 10 pcs.'
                        : 'Edit angka stok dasar dalam pcs.')
                    ->numeric()
                    ->integer()
                    ->minValue(0)
                    ->default(0)
                    ->required()
                    ->live()
                    ->dehydrateStateUsing(function ($state, Get $get, string $operation): int {
                        if ($operation !== 'create') {
                            return (int) $state;
                        }

                        $conversion = Item::UNIT_CONVERSIONS[$get('unit') ?: 'pcs'] ?? 1;

                        return (int) $state * $conversion;
                    }),
                Placeholder::make('stock_preview')
                    ->label('Tampilan stok')
                    ->content(function (Get $get, string $operation): string {
                        $unit = (string) ($get('unit') ?: 'pcs');
                        $quantity = (int) ($get('stock') ?: 0);
                        $conversion = Item::UNIT_CONVERSIONS[$unit] ?? 1;

                        if ($operation === 'edit') {
                            $total = $quantity;

                            if ($unit === 'pcs') {
                                return "{$total} Pcs";
                            }

                            $whole = intdiv($total, $conversion);
                            $remainder = $total % $conversion;

                            return $remainder > 0
                                ? "{$whole} " . ucfirst($unit) . " {$remainder} Pcs ({$total} Pcs)"
                                : "{$whole} " . ucfirst($unit) . " ({$total} Pcs)";
                        }

                        $total = $quantity * $conversion;

                        if ($unit === 'pcs') {
                            return "{$total} Pcs";
                        }

                        return "{$quantity} " . ucfirst($unit) . " ({$total} Pcs)";
                    })
                    ->columnSpanFull(),
                TextInput::make('minimum_stock')
                    ->label('Batas stok minimum')
                    ->numeric()
                    ->integer()
                    ->minValue(0)
                    ->default(0)
                    ->required(),
                DatePicker::make('expiry_date')
                    ->label('Tanggal kedaluwarsa')
                    ->native(false),
                Textarea::make('notes')
                    ->label('Catatan')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
