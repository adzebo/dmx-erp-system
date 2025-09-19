<?php

namespace App\Filament\Pages;

use Filament\Forms;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class Profile extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $title = 'Profile';
    protected static ?string $navigationIcon = 'heroicon-o-user';
    protected static ?string $slug = 'profile';

    // ✅ Tell Filament which Blade view to use
    protected static string $view = 'filament.pages.profile';

    public $language;

    public function mount(): void
    {
        /** @var User $user */
        $user = Auth::user();

        $this->language = $user->language ?? 'de';

        $this->form->fill([
            'language' => $this->language,
        ]);
    }

    protected function getFormSchema(): array
    {
        return [
            Forms\Components\Select::make('language')
                ->label(__('Preferred Language'))
                ->options([
                    'de' => 'Deutsch',
                    'en' => 'English',
                    'bs' => 'Bosanski',
                    'tr' => 'Türkçe',
                    'fr' => 'Français',
                    'ar' => 'العربية',
                    'zh' => '中文',
                ])
                ->required()
                ->reactive()
                ->afterStateUpdated(function ($state) {
                    app()->setLocale($state); // switch immediately
                }),
        ];
    }

    public function save(): void {
        /** @var User $user */
        $user = Auth::user();

        $user->fill([
            'language' => $this->form->getState()['language'],
        ]);

        $user->save();

        app()->setLocale($user->language);

        // Filament v3: use Notifications instead of notify()
        \Filament\Notifications\Notification::make()
            ->title(__('Language updated!'))
            ->success()
            ->send();

              redirect()->route('filament.admin.pages.dashboard');
        
    }

}
