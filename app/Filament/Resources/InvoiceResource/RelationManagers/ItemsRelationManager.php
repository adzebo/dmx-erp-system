<?php

namespace App\Filament\Resources\InvoiceResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Actions\Action;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';
    protected static ?string $recordTitleAttribute = 'description';

   public function form(Forms\Form $form): Forms\Form
{
    return $form->schema([
        TextInput::make('description')->required(),

        TextInput::make('quantity')
            ->numeric()
            ->required()
            ->reactive(),

        TextInput::make('unit_price')
            ->numeric()
            ->required()
            ->reactive(),


       TextInput::make('total')
    ->label('Total')
    ->disabled()
    ->dehydrated(false)
    ->suffixAction(
        Action::make('recalculate')
            ->label(false)
            ->icon('heroicon-o-arrow-path') // ✅ updated icon
            ->action(function ($record, $get, $set) {
                $set('total', ($get('quantity') ?? 0) * ($get('unit_price') ?? 0));
            })
    ),
    ]);
}
    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('description'),
                TextColumn::make('quantity'),
                TextColumn::make('unit_price')->money('EUR', true),
                TextColumn::make('total')->money('EUR', true),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['total'] = ($data['quantity'] ?? 0) * ($data['unit_price'] ?? 0);
        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['total'] = ($data['quantity'] ?? 0) * ($data['unit_price'] ?? 0);
        return $data;
    }

    protected function saved($record): void
    {
        parent::saved($record);

        // Update parent invoice total in DB
        $this->ownerRecord->update([
            'amount' => $this->ownerRecord->items()->sum('total'),
        ]);
    }

    protected function deleted($record): void
    {
        parent::deleted($record);

        // Update parent invoice total in DB
        $this->ownerRecord->update([
            'amount' => $this->ownerRecord->items()->sum('total'),
        ]);
    }
}
