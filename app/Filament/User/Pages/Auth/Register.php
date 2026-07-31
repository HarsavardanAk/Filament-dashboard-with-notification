<?php

namespace App\Filament\User\Pages\Auth;

use App\Models\User;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Auth\Register as BaseRegister;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Filament\Http\Responses\Auth\Contracts\RegistrationResponse;
use Illuminate\Http\RedirectResponse;

class Register extends BaseRegister
{
    protected static string $view = 'filament-panels::pages.auth.register';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->label('Full Name')
                    ->required()
                    ->maxLength(255),
                    
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(User::class),
                    
                TextInput::make('password')
                    ->password()
                    ->required()
                    ->rule(Password::default())
                    ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                    ->same('password_confirmation'),
                    
                TextInput::make('password_confirmation')
                    ->password()
                    ->label('Confirm Password')
                    ->required(),
            ])
            ->statePath('data');
    }

    protected function handleRegistration(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'is_admin' => false,
        ]);
    }

    public function register(): ?RegistrationResponse
    {
        $this->callHook('beforeValidate');
        
        $data = $this->form->getState();
        
        $this->callHook('afterValidate');
        
        $user = $this->handleRegistration($data);
        
        $this->callHook('afterRegister');
        
        // Redirect to login page instead of automatically logging in
        return app(RegistrationResponse::class);
    }

    protected function getRedirectUrl(): string
    {
        return route('filament.user.auth.login'); // Redirect to user login page
    }
}