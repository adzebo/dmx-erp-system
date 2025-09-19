<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContractResource\Pages;
use App\Filament\Resources\ContractResource\RelationManagers;
use App\Models\Contract;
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
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;

class ContractResource extends Resource
{
    protected static ?string $model = Contract::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Contracts';
    protected static ?string $navigationGroup = 'Management';



public static function form(Form $form): Form
{
    return $form
        ->schema([
            Select::make('client_id')
                ->label('Client')
                ->relationship('client', 'name')
                ->required(),

            Select::make('order_id')
                ->label('Order')
                ->relationship('order', 'order_number'),

            TextInput::make('contract_number')
                ->required()
                ->unique(ignoreRecord: true),

            DatePicker::make('start_date')
                ->required(),

            DatePicker::make('end_date'),

            Textarea::make('description'),

            Select::make('status')
                ->options([
                    'draft' => 'Draft',
                    'active' => 'Active',
                    'expired' => 'Expired',
                    'terminated' => 'Terminated',
                ])
                ->required(),
        ]);
}

    public static function table(Table $table): Table
{
    return $table
        ->columns([
            TextColumn::make('contract_number')->sortable()->searchable(),
            TextColumn::make('client.name')->label('Client')->sortable()->searchable(),
            TextColumn::make('order.order_number')->label('Order')->sortable()->searchable(),
            TextColumn::make('start_date')->date()->sortable(),
            TextColumn::make('end_date')->date()->sortable(),
            TextColumn::make('status')
                ->formatStateUsing(fn ($state) => ucfirst($state))
                ->colors([
                    'primary' => fn ($state) => $state === 'draft',
                    'success' => fn ($state) => $state === 'active',
                    'warning' => fn ($state) => $state === 'expired',
                    'danger'  => fn ($state) => $state === 'terminated',
                ])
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
            'index' => Pages\ListContracts::route('/'),
            'create' => Pages\CreateContract::route('/create'),
            'edit' => Pages\EditContract::route('/{record}/edit'),
        ];
    }
}
