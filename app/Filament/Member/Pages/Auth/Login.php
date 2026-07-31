<?php

namespace App\Filament\Member\Pages\Auth;

use Filament\Pages\Auth\Login as BaseLogin;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;
use Illuminate\Validation\ValidationException;
use Filament\Notifications\Notification;

class Login extends BaseLogin
{
    public function authenticate(): ?LoginResponse
    {
        try {
            $data = $this->form->getState();

            if (!auth()->guard('member')->attempt([
                'email' => $data['email'],
                'password' => $data['password'],
            ], $data['remember'])) {
                throw ValidationException::withMessages([
                    'email' => __('filament-panels::pages/auth/login.messages.failed'),
                ]);
            }

            // Successful login, return response
            return app(LoginResponse::class);

        } catch (ValidationException $e) {
            throw $e; // will be shown in the form
        } catch (\Exception $e) {
            Notification::make()
                ->title('Login Error')
                ->body($e->getMessage())
                ->danger()
                ->send();

            return null;
        }
    }

    protected function canResetPassword(): bool
    {
        return true;
    }

    protected function canRegister(): bool
    {
        return true;
    }
}
