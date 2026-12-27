<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): ?string { return __('admin.groups.users'); }
    public static function getNavigationLabel(): string { return __('admin.resources.user.plural'); }
    public static function getModelLabel(): string { return __('admin.resources.user.label'); }
    public static function getPluralModelLabel(): string { return __('admin.resources.user.plural'); }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->label(__('admin.fields.name'))->required()->maxLength(255),
            Forms\Components\TextInput::make('email')->label(__('admin.fields.email'))->email()->maxLength(255)->unique(ignoreRecord: true)->required(),
            Forms\Components\TextInput::make('phone')->label(__('admin.fields.phone'))->tel()->maxLength(20),
            Forms\Components\DateTimePicker::make('email_verified_at')->label(__('admin.fields.email_verified_at'))->default(now()),
            Forms\Components\TextInput::make('password')->label(__('admin.fields.password'))->password()->dehydrated(fn ($state) => filled($state))->required(fn (Page $livewire): bool => $livewire instanceof CreateRecord),
            Forms\Components\Toggle::make('is_admin')->label(__('admin.fields.is_admin'))->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label(__('admin.fields.name'))->searchable(),
                Tables\Columns\TextColumn::make('email')->label(__('admin.fields.email'))->searchable(),
                Tables\Columns\TextColumn::make('phone')->label(__('admin.fields.phone'))->searchable()->toggleable(),
                Tables\Columns\IconColumn::make('is_admin')->label(__('admin.fields.is_admin'))->boolean(),
                Tables\Columns\TextColumn::make('email_verified_at')->label(__('admin.fields.email_verified_at'))->dateTime()->toggleable(),
                Tables\Columns\TextColumn::make('created_at')->label(__('admin.fields.created_at'))->dateTime()->sortable(),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'email', 'phone'];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
