<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OfferResource\Pages;
use App\Filament\Resources\OfferResource\RelationManagers;
use App\Models\Offer;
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

class OfferResource extends Resource
{
    protected static ?string $model = Offer::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Offers';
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

            TextInput::make('offer_number')
                ->required()
                ->unique(ignoreRecord: true),

            DatePicker::make('valid_until'),

            TextInput::make('total')
                ->numeric()
                ->required(),

            Textarea::make('description'),

            Select::make('status')
                ->options([
                    'draft' => 'Draft',
                    'sent' => 'Sent',
                    'accepted' => 'Accepted',
                    'rejected' => 'Rejected',
                ])
                ->required(),
        ]);
}
   public static function table(Table $table): Table
{
    return $table
        ->columns([
            TextColumn::make('offer_number')->sortable()->searchable(),
            TextColumn::make('client.name')->label('Client')->sortable()->searchable(),
            TextColumn::make('order.order_number')->label('Order')->sortable()->searchable(),
            TextColumn::make('valid_until')->date()->sortable(),
            TextColumn::make('total')->money('EUR', true),
            TextColumn::make('status')
                ->formatStateUsing(fn ($state) => ucfirst($state))
                ->colors([
                    'primary' => fn ($state) => $state === 'draft',
                    'warning' => fn ($state) => $state === 'sent',
                    'success' => fn ($state) => $state === 'accepted',
                    'danger' => fn ($state) => $state === 'rejected',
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
            'index' => Pages\ListOffers::route('/'),
            'create' => Pages\CreateOffer::route('/create'),
            'edit' => Pages\EditOffer::route('/{record}/edit'),
        ];
    }
}
