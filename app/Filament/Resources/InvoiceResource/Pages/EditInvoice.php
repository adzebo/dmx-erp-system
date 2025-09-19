<?php

namespace App\Filament\Resources\InvoiceResource\Pages;

use App\Filament\Resources\InvoiceResource;
use Filament\Resources\Pages\EditRecord;

class EditInvoice extends EditRecord
{
    protected static string $resource = InvoiceResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Ensure amount is preserved; items are managed via modal
        $data['amount'] = $data['amount'] ?? $this->record->amount;
        return $data;
    }

    protected function handleRecordSaved(): void
    {
        parent::handleRecordSaved();

        // Nothing else needed — ItemsRelationManager updates total
    }

    protected function getRedirectUrl(): string
    {
        // Redirect to the index (list) page after save
        return $this->getResource()::getUrl('index');
    }
}
