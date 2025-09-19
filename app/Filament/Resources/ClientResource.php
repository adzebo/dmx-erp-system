<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ClientResource\Pages;
use App\Filament\Resources\ClientResource\RelationManagers;
use App\Models\Client;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ClientResource extends Resource
{
    protected static ?string $model = Client::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group'; // icon in menu
    protected static ?string $navigationLabel = 'Clients';
    protected static ?string $navigationGroup = 'Management';

   public static function form(Form $form): Form
{
    return $form->schema([
        Forms\Components\TextInput::make('client_id')
            ->label('Client ID')
            ->numeric()
            ->required()
            ->unique(ignoreRecord: true)
            ->default(function () {
                $lastClientId = \App\Models\Client::max('client_id');
                return $lastClientId ? $lastClientId + 1 : 800;
            }),
        Forms\Components\TextInput::make('name')->required(),
        Forms\Components\TextInput::make('email')->email()->required(),
        Forms\Components\TextInput::make('phone'),
        Forms\Components\TextInput::make('company'),
        Forms\Components\Textarea::make('notes')->label('Notes')->rows(3),
        Forms\Components\Select::make('category')
            ->label('Category')
            ->options([
                'VIP' => 'VIP',
                'Regular' => 'Regular',
                'Prospect' => 'Prospect',
            ])
            ->default('Regular')
            ->required(),

        // New address fields
        Forms\Components\TextInput::make('street')->label('Street'),
        Forms\Components\TextInput::make('house_number')->label('House Number'),
        Forms\Components\TextInput::make('zip')->label('ZIP / PLZ'),
        Forms\Components\TextInput::make('city')->label('City'),
        Forms\Components\TextInput::make('region')->label('Region (optional)'),

        // Optional: language
        Forms\Components\Select::make('language')
            ->label('Preferred Language')
        ->options([
                'de' => 'Deutsch',
                'en' => 'English',
                'bs' => 'Bosnian',
                'tr' => 'Turkish',
                'fr' => 'French',
                'ar' => 'Arabic',
                'zh' => 'Chinese',
            ])
        ->default('de'),
    ]);
}

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('client_id')->label('Client ID')->sortable(),
                Tables\Columns\TextColumn::make('name')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('email')->searchable(),
                Tables\Columns\TextColumn::make('phone'),
                Tables\Columns\TextColumn::make('company'),
                Tables\Columns\TextColumn::make('notes')->label('Notes')->limit(50),
                Tables\Columns\TextColumn::make('category')
                ->label('Category')
                ->sortable()
                ->searchable()
                ->badge() // makes it a colored badge
                ->colors([
                    'primary' => 'VIP',
                    'success' => 'Regular',
                    'warning' => 'Prospect',
                    'danger' => 'Other',
                ]),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'VIP' => 'VIP',
                        'Regular' => 'Regular',
                        'Prospect' => 'Prospect',
                        'Other' => 'Other',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClients::route('/'),
            'create' => Pages\CreateClient::route('/create'),
            'edit' => Pages\EditClient::route('/{record}/edit'),
        ];
    }
}
