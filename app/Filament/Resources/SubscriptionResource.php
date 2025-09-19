<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SubscriptionResource\Pages;
use App\Models\Subscription;
use App\Models\Client;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Actions\Action;
use Illuminate\Support\Facades\Artisan;
use Filament\Notifications\Notification;

class SubscriptionResource extends Resource
{
    protected static ?string $model = Subscription::class;
    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';
    protected static ?string $navigationLabel = 'Subscriptions';
    protected static ?string $navigationGroup = 'Management';

    public static function form(Form $form): Form
{
    return $form->schema([
        Forms\Components\Select::make('client_id')
            ->label('Client')
            ->relationship('client', 'name')
            ->required(),

        Forms\Components\DatePicker::make('start_date')
            ->label('Start Date')
            ->default(fn () => now())
            ->required(),

        Forms\Components\Select::make('recurring_interval')
            ->label('Recurring Interval')
            ->options([
                'weekly' => 'Weekly',
                'monthly' => 'Monthly',
                'quarterly' => 'Quarterly',
                'yearly' => 'Yearly',
            ])
            ->default('monthly') // default can be any of the ENUM values
            ->required(),

        Forms\Components\TextInput::make('amount')
            ->label('Recurring Amount')
            ->numeric()
            ->required(),

        Forms\Components\Textarea::make('notes')
            ->label('Notes')
            ->rows(3),
    ]);
}

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->sortable(),
                TextColumn::make('client.name')->label('Client')->sortable()->searchable(),
                TextColumn::make('start_date')->date(),
                TextColumn::make('recurring_interval')->label('Interval (days)'),
                TextColumn::make('amount')->money('EUR', true),
                TextColumn::make('next_payment_date')->date(),
                TextColumn::make('notes')->limit(50),
            ])
            ->filters([
                SelectFilter::make('client')
                    ->relationship('client', 'name'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->headerActions([
                Action::make('generate_invoices')
                    ->label('Generate Due Invoices')
                    ->button()
                    ->color('primary')
                    ->icon('heroicon-o-currency-dollar')
                    ->requiresConfirmation()
                    ->action(function () {
                        // Call the subscription invoice generation command
                        Artisan::call('subscriptions:generate-invoices');

                        // Show notification
                        Notification::make()
                            ->title('Subscription invoices generated!')
                            ->success()
                            ->send();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSubscriptions::route('/'),
            'create' => Pages\CreateSubscription::route('/create'),
            'edit' => Pages\EditSubscription::route('/{record}/edit'),
        ];
    }
}
