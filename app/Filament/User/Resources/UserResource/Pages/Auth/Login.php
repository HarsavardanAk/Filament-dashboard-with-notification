<?php

namespace App\Filament\User\Pages\Auth;

use Filament\Pages\Auth\Login as BaseLogin;
use Illuminate\View\View;

class Login extends BaseLogin
{
    public function mount(): void
    {
        parent::mount();

        if (auth()->check() && auth()->user()->is_admin) {
            $this->redirect(route('filament.admin.pages.dashboard'));
        }
    }

    protected function getCredentialsFromFormData(array $data): array
    {
        return [
            'email' => $data['email'],
            'password' => $data['password'],
            'is_admin' => false,
        ];
    }

    public function render(): View
    {
        if (auth()->check() && auth()->user()->is_admin) {
            $this->redirect(route('filament.admin.pages.dashboard'));
        }

        return parent::render();
    }
}