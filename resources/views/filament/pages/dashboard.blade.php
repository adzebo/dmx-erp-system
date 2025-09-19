<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Welcome header --}}
        <div class="text-center">
            <h1 class="text-2xl font-bold">
                {{ __('messages.welcome_dashboard', ['name' => auth()->user()->name]) }}
            </h1>
            <p class="text-gray-600">
                {{ __('messages.dashboard_subtitle') }}
            </p>
            <p>DMX DASHBOARD</p>
        </div>

        {{-- Quick stats cards --}}
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <div class="p-6 bg-white shadow rounded-xl">
                <h2 class="text-lg font-semibold">{{ __('messages.total_clients') }}</h2>
                <p class="mt-2 text-3xl font-bold text-indigo-600">
                    {{ \App\Models\Client::count() }}
                </p>
            </div>

            <div class="p-6 bg-white shadow rounded-xl">
                <h2 class="text-lg font-semibold">{{ __('messages.active_users') }}</h2>
                <p class="mt-2 text-3xl font-bold text-green-600">
                    {{ \App\Models\User::count() }}
                </p>
            </div>

            <div class="p-6 bg-white shadow rounded-xl">
                <h2 class="text-lg font-semibold">{{ __('messages.latest_updates') }}</h2>
                <p class="mt-2 text-gray-500 text-sm">
                    {{ now()->translatedFormat('d F Y, H:i') }}
                </p>
            </div>
        </div>
    </div>
</x-filament-panels::page>
