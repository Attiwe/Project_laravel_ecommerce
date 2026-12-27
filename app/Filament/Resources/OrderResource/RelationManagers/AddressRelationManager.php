<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class AddressRelationManager extends RelationManager
{
    protected static string $relationship = 'address';

    public static function getTitle(\Illuminate\Database\Eloquent\Model $ownerRecord, string $pageClass): string
    {
        return __('admin.fields.shipping_zone');
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('first_name')->label(__('admin.fields.first_name'))->required()->maxLength(255),
            TextInput::make('last_name')->label(__('admin.fields.last_name'))->required()->maxLength(255),
            TextInput::make('city')->label(__('admin.fields.city'))->required()->maxLength(255),
            TextInput::make('state')->label(__('admin.fields.state'))->required()->maxLength(255),
            TextInput::make('Zip_code')->label(__('admin.fields.zip_code'))->maxLength(20),
            TextInput::make('phone')->label(__('admin.fields.phone'))->required()->maxLength(20)->tel(),
            TextInput::make('street_address')->label(__('admin.fields.street_address'))->required()->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('phone')
            ->columns([
                Tables\Columns\TextColumn::make('full_name')->label(__('admin.fields.name')),
                Tables\Columns\TextColumn::make('phone')->label(__('admin.fields.phone'))->searchable(),
                Tables\Columns\TextColumn::make('city')->label(__('admin.fields.city')),
                Tables\Columns\TextColumn::make('state')->label(__('admin.fields.state')),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
