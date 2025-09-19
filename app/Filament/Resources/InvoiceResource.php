<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InvoiceResource\Pages;
use App\Filament\Resources\InvoiceResource\RelationManagers\ItemsRelationManager;
use App\Models\Invoice;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Invoices';
    protected static ?string $navigationGroup = 'Management';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Select::make('client_id')
            ->label('Client')
            ->relationship('client', 'name')
            ->required()
            ->reactive() // important: makes changes trigger updates in dependent fields
            ->afterStateUpdated(function ($state, callable $set) {
                if ($state) {
                    // Auto-generate invoice number when client is selected
                    $set('number', \App\Models\Invoice::generateInvoiceNumber($state));
                }
            }),
            TextInput::make('number')
                ->label('Invoice Number')
                ->required()
                ->maxLength(50)
                ->reactive(),


            DatePicker::make('date')
                ->label('Invoice Date')
                ->required(),

            TextInput::make('amount')
                ->label('Total Amount')
                ->disabled()
                ->dehydrated(false)
                ->default(0),

            Select::make('status')
                ->label('Status')
                ->options([
                    'pending' => 'Pending',
                    'paid' => 'Paid',
                    'overdue' => 'Overdue',
                ])
                ->required(),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->sortable(),
                TextColumn::make('number')->label('Invoice Number')->sortable(),
                TextColumn::make('client.name')->label('Client')->sortable()->searchable(),
                TextColumn::make('date')->date(),
                TextColumn::make('amount')->money('EUR', true),
                TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'paid',
                        'danger'  => 'overdue',
                    ]),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('client')
                    ->relationship('client', 'name'),

                Tables\Filters\SelectFilter::make('year')
                    ->label('Filter by Year')
                    ->options(function () {
                        return Invoice::query()
                            ->selectRaw('YEAR(`date`) as year')
                            ->distinct()
                            ->orderByDesc('year')
                            ->pluck('year', 'year')
                            ->toArray();
                    })
                    ->query(function (Builder $query, array $data) {
                        return isset($data['year']) ? $query->whereYear('date', $data['year']) : $query;
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListInvoices::route('/'),
            'create' => Pages\CreateInvoice::route('/create'),
            'edit'   => Pages\EditInvoice::route('/{record}/edit'),
        ];
    }
}
