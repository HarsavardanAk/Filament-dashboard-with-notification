<?php

namespace App\Filament\Member\Pages\Auth;

use App\Models\Member;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Auth\Register as BaseRegister;
use Filament\Http\Responses\Auth\Contracts\RegistrationResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Http\RedirectResponse;

class Register extends BaseRegister
{
    protected static string $view = 'filament-panels::pages.auth.register';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                $this->getNameFormComponent(),
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getPasswordConfirmationFormComponent(),
            ])
            ->statePath('data');
    }

    protected function getEmailFormComponent(): Component 
    {
        return TextInput::make('email')
            ->label('Email Address')
            ->email()
            ->required()
            ->maxLength(255)
            ->unique('members');
    }

    protected function getPasswordFormComponent(): Component
    {
        return TextInput::make('password')
            ->label('Password')
            ->password()
            ->required()
            ->rule(Password::default())
            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
            ->same('passwordConfirmation')
            ->validationAttribute('password');
    }

    protected function getCredentialsFromFormData(array $data): array
    {
        return [
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ];
    }

    protected function handleRegistration(array $data): Member // Changed return type to Member
    {
        return Member::create($this->getCredentialsFromFormData($data));
    }

    public function register(): ?RegistrationResponse
    {
        $this->callHook('beforeValidate');

        $data = $this->form->getState();

        $this->callHook('afterValidate');

        $member = $this->handleRegistration($data);

        $this->callHook('afterRegister');

        // Send notification to admin about new registration
        $this->sendAdminNotification($member);

        // Return a custom response that redirects to member login
        return new class implements RegistrationResponse {
            public function toResponse($request)
            {
                // Redirect to member login page with success message
                return redirect()->route('filament.member.auth.login')
                    ->with('status', 'Registration successful! Please login with your credentials.');
            }
        };
    }

    protected function sendAdminNotification(Member $member) // Now expects Member type
    {
        try {
            $admin = \App\Models\User::where('is_admin', true)->first();
            if ($admin) {
                $admin->notify(new \App\Notifications\UserLoggedInNotification($member));
            }
        } catch (\Exception $e) {
            // Log error but don't interrupt registration
            logger()->error('Failed to send admin notification: ' . $e->getMessage());
        }
    }
}