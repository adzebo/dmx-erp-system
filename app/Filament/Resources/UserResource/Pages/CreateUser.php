<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    // Sync roles after creating user
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // password already hashed in form, no extra handling needed
        return $data;
    }

    protected function afterCreate(): void
    {
        // Sync roles
        $roles = $this->form->getState()['roles'] ?? [];
        $this->record->syncRoles($roles);
    }
}
