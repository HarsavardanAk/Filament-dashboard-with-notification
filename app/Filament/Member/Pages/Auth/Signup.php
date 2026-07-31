<?php

namespace App\Filament\Member\Pages;

use App\Models\Member;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\PasswordInput; // Added this import
use Filament\Forms\Form;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Hash;

class Signup extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-user-plus';
    protected static string $view = 'filament.pages.signup';
    protected static ?string $title = 'Member Sign Up';
    protected static ?string $navigationLabel = 'Sign Up';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->unique('members')
                    ->maxLength(255),
                TextInput::make('password')
                ->password()
                ->required()
                ->minLength(8)
                ->same('password_confirmation')
                ->dehydrateStateUsing(fn ($state) => Hash::make($state)),
                TextInput::make('password_confirmation')
                ->password()
                ->required()
                ->minLength(8)
                ->same('password_confirmation')
                ->dehydrateStateUsing(fn ($state) => Hash::make($state)),
            ])
            ->statePath('data');
    }

    public function create(): void
    {
        $data = $this->form->getState();
        
        Member::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password']
        ]);
        
        $this->redirect(route('filament.member.pages.dashboard'));
    }
}