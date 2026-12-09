<?php

namespace App\Filament\Resources\Items\Tables;

use App\Models\Item;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama barang')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category')
                    ->label('Kategori')
                    ->searchable(),
                TextColumn::make('unit')
                    ->label('Satuan'),
                TextColumn::make('selling_price')
                    ->label('Harga Jual (pcs)')
                    ->money('IDR'),
                TextColumn::make('stock_display')
                    ->label('Stok')
                    ->badge()
                    ->color(fn ($record): string => $record->stock <= $record->minimum_stock ? 'danger' : 'success'),
                TextColumn::make('minimum_stock')
                    ->label('Minimum'),
                TextColumn::make('expiry_date')
                    ->label('Kedaluwarsa')
                    ->date('d M Y'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('addStock')
                    ->label('Tambah stok')
                    ->icon('heroicon-o-plus')
                    ->color('success')
                    ->modalHeading('Tambah stok barang')
                    ->form([
                        TextInput::make('quantity')
                            ->label('Jumlah')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->required(),
                        Select::make('unit')
                            ->label('Satuan')
                            ->options(fn (Item $record): array => [
                                'pcs' => 'Pcs',
                                $record->unit => ucfirst($record->unit),
                            ])
                            ->default('pcs')
                            ->required(),
                    ])
                    ->action(function (Item $record, array $data): void {
                        $conversion = Item::UNIT_CONVERSIONS[$record->unit] ?? 1;
                        $amount = (int) $data['quantity'] * ($data['unit'] === 'pcs' ? 1 : $conversion);

                        $record->increment('stock', $amount);

                        Notification::make()
                            ->title('Stok berhasil ditambahkan')
                            ->body("Stok bertambah {$amount} pcs.")
                            ->success()
                            ->send();
                    }),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->recordActionsColumnLabel('Action')
            ->recordActionsAlignment('right')
            ->paginationPageOptions([10, 25, 50, 100])
            ->defaultPaginationPageOption(10)
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
