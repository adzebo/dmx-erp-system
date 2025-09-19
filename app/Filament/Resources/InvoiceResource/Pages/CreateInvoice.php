<?php

namespace App\Filament\Resources\InvoiceResource\Pages;

use App\Filament\Resources\InvoiceResource;
use Filament\Resources\Pages\CreateRecord;

class CreateInvoice extends CreateRecord
{
    protected static string $resource = InvoiceResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Ensure amount is initialized (items are added via modal)
        $data['amount'] = $data['amount'] ?? 0;
        return $data;
    }

    protected function handleRecordCreated(): void
    {
        parent::handleRecordCreated();

        // Nothing else needed — items are added via modal, total auto-updates
    }
}
