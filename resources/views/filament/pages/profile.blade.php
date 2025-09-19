<x-filament-panels::page>
    <div class="space-y-6">
        <div>
            <h2 class="text-2xl font-bold tracking-tight">
                {{ __('Profile Settings') }}
            </h2>
            <p class="text-sm text-gray-600 dark:text-gray-400">
                {{ __('Manage your personal preferences and language settings here.') }}
            </p>
        </div>

        <div class="filament-forms">
            {{ $this->form }}
        </div>

        <div class="flex justify-end">
            <x-filament::button wire:click="save">
                {{ __('Save Changes') }}
            </x-filament::button>
        </div>
    </div>
</x-filament-panels::page>