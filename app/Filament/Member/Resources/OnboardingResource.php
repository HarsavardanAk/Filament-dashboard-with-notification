<?php

namespace App\Filament\Member\Resources;

use App\Filament\Member\Resources\OnboardingResource\Pages;
use App\Models\Onboarding;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
class OnboardingResource extends Resource
{
    protected static ?string $model = Onboarding::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'My Onboarding';
    protected static ?string $navigationGroup = 'Onboarding';

    public static function form(Form $form): Form
{
    return $form->schema([

        Forms\Components\Section::make('Personal Information')
            ->schema([
                Forms\Components\TextInput::make('full_name')->required(),
                Forms\Components\TextInput::make('phone')->tel(),
                Forms\Components\TextInput::make('email')->email(),
                Forms\Components\DatePicker::make('dob')->label('Date of Birth'),
            ])->columns(2),

        Forms\Components\Section::make('Bank Information')
            ->schema([
                Forms\Components\TextInput::make('bank_name'),
                Forms\Components\TextInput::make('account_number'),
                Forms\Components\TextInput::make('ifsc_code')->label('IFSC Code'),
            ])->columns(2),

        Forms\Components\Section::make('Location')
            ->schema([
                Forms\Components\TextInput::make('address_line1')->label('Address Line 1'),
                Forms\Components\TextInput::make('address_line2')->label('Address Line 2'),
                Forms\Components\TextInput::make('city'),
                Forms\Components\TextInput::make('state'),
                Forms\Components\TextInput::make('postal_code'),
                Forms\Components\TextInput::make('country')->default('India'),
            ])->columns(2),
    ]);
}


    public static function table(Table $table): Table
{
    return $table
        ->modifyQueryUsing(fn (Builder $query) =>
            $query->where('member_id', auth()->id())
        )
        ->columns([
            Tables\Columns\TextColumn::make('full_name')->searchable(),
            Tables\Columns\TextColumn::make('phone'),
            Tables\Columns\TextColumn::make('email'),
            Tables\Columns\TextColumn::make('dob'),
            Tables\Columns\TextColumn::make('bank_name'),
            Tables\Columns\TextColumn::make('account_number'),
            Tables\Columns\TextColumn::make('ifsc_code'),
            Tables\Columns\TextColumn::make('address_line1'),
            Tables\Columns\TextColumn::make('address_line2'),
            Tables\Columns\TextColumn::make('city'),
            Tables\Columns\TextColumn::make('state'),
            Tables\Columns\TextColumn::make('postal_code'),
            Tables\Columns\TextColumn::make('country'),
            Tables\Columns\BadgeColumn::make('status')
                ->colors([
                    'warning'   => 'pending_hr',
                    'info'      => 'pending_manager',
                    'secondary' => 'pending_director',
                    'success'   => 'approved',
                    'danger'    => 'rejected',
                ]),
        ])
        ->actions([
            Tables\Actions\ViewAction::make(),
            Tables\Actions\EditAction::make()
                ->visible(fn ($record) => $record->member_id === auth()->id()), // 👈 only owner sees edit
        ]);
}

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOnboardings::route('/'),
            'create' => Pages\CreateOnboarding::route('/create'),
        ];
    }
}
