<?php

namespace App\Filament\Director\Resources;

use App\Models\Onboarding;
use Filament\Tables\Actions\Action;
use App\Filament\Director\Resources\OnboardingResource\Pages;
use App\Filament\Director\Resources\OnboardingResource\RelationManagers;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Director\Widgets\OnboardingStatusFilter;

class OnboardingResource extends Resource
{
    protected static ?string $model = Onboarding::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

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
            ->columns([
                Tables\Columns\TextColumn::make('member.id')->label('Member ID'),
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
                Tables\Columns\TextColumn::make('status')
                    ->colors([
                        'warning'   => 'pending_hr',
                        'info'      => 'pending_manager',
                        'secondary' => 'pending_director',
                        'success'   => 'approved',
                        'danger'    => 'rejected',
                    ]),
                Tables\Columns\TextColumn::make('created_at')->dateTime(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                
                // ✅ Approve button
                Tables\Actions\Action::make('approve')
                    ->label('Approve')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => $record->status === 'pending_director')
                    ->action(function ($record) {
                        $record->update(['status' => 'approved']);
                    }),

                // ✅ Reject button (with reason)
                Tables\Actions\Action::make('reject')
                    ->label('Reject')
                    ->color('danger')
                    ->visible(fn ($record) => $record->status === 'pending_director')
                    ->requiresConfirmation()
                    ->form([
                        Forms\Components\Textarea::make('reason')
                            ->label('Rejection Reason')
                            ->required(),
                    ])
                    ->action(function (Onboarding $record, array $data) {
                        $record->update([
                            'status' => 'rejected',
                            'rejection_reason' => $data['reason'],
                        ]);
                        
                        // The notification will be automatically sent by the observer
                        // when the status changes to rejected
                    }),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        if (request()->filled('status')) {
            $query->where('status', request('status'));
        }

        return $query;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOnboardings::route('/'),
            'create' => Pages\CreateOnboarding::route('/create'),
            'edit' => Pages\EditOnboarding::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->admin_role === 'director';
    }
}