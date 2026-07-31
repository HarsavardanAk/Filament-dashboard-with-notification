<?php

namespace App\Filament\Member\Resources;

use App\Filament\Member\Resources\MemberPostResource\Pages;
use App\Models\MemberPost;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;

class MemberPostResource extends Resource
{
    protected static ?string $model = MemberPost::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'My Dashboard'; // groups in sidebar

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('title')->required(),
            Forms\Components\Textarea::make('content')->required(),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('title')->searchable(),
            Tables\Columns\TextColumn::make('content')->searchable(),
            Tables\Columns\TextColumn::make('created_at')->dateTime(),
        ])
         ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMemberPosts::route('/'),
            'create' => Pages\CreateMemberPost::route('/create'),
            'edit' => Pages\EditMemberPost::route('/{record}/edit'),
        ];
    }
}
