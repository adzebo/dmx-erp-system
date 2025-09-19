<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

        protected static ?string $navigationGroup = 'Management';

public static function form(Form $form): Form
{
    return $form
        ->schema([
            Select::make('client_id')
                ->label('Client')
                ->relationship('client', 'name')
                ->required(),
            TextInput::make('order_number')
                ->required()
                ->unique(ignoreRecord: true),
            TextInput::make('total')
                ->numeric()
                ->required(),
            Select::make('status')
                ->options([
                    'pending' => 'Pending',
                    'processing' => 'Processing',
                    'completed' => 'Completed',
                    'cancelled' => 'Cancelled',
                ])
                ->required(),
        ]);
}



public static function table(Table $table): Table
{
    return $table
        ->columns([
            TextColumn::make('order_number')
                ->sortable()
                ->searchable(),

            TextColumn::make('client.name')
                ->label('Client')
                ->sortable()
                ->searchable(),

            TextColumn::make('total')
                ->money('EUR', true),

            // Updated status column without BadgeColumn
TextColumn::make('status')
    ->label('Status')
    ->sortable()
    ->searchable()
    ->formatStateUsing(fn ($state) => ucfirst($state)) // maps "pending" → "Pending"
    ->colors([
        'primary' => fn ($state) => $state === 'pending',
        'warning' => fn ($state) => $state === 'processing',
        'success' => fn ($state) => $state === 'completed',
        'danger' => fn ($state) => $state === 'cancelled',
    ]),

            TextColumn::make('created_at')
                ->dateTime()
                ->sortable(),
        ])
        ->filters([
            //
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\DeleteBulkAction::make(),
        ]);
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
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
