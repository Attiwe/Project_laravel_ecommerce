<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PolicyResource\Pages;
use App\Models\Policy;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PolicyResource extends Resource
{
    protected static ?string $model = Policy::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    public static function getNavigationGroup(): ?string { return __('admin.groups.content'); }
    public static function getNavigationLabel(): string { return __('admin.resources.policy.plural'); }
    public static function getModelLabel(): string { return __('admin.resources.policy.label'); }
    public static function getPluralModelLabel(): string { return __('admin.resources.policy.plural'); }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make(__('admin.sections.policy'))->schema([
                TextInput::make('slug')->label(__('admin.fields.slug'))->required()->unique(ignoreRecord: true)->helperText(__('admin.helpers.policy_slug')),
                Toggle::make('is_active')->label(__('admin.fields.is_active'))->default(true),
                TextInput::make('title')->label(__('admin.fields.title'))->required(),
                TextInput::make('title_ar')->label(__('admin.fields.title_ar')),
                MarkdownEditor::make('content')->label(__('admin.fields.content'))->required()->columnSpanFull(),
                MarkdownEditor::make('content_ar')->label(__('admin.fields.content_ar'))->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('slug')->label(__('admin.fields.slug'))->badge()->sortable(),
            TextColumn::make('title')->label(__('admin.fields.title'))->searchable(),
            TextColumn::make('title_ar')->label(__('admin.fields.title_ar')),
            IconColumn::make('is_active')->label(__('admin.fields.is_active'))->boolean(),
            TextColumn::make('updated_at')->label(__('admin.fields.updated_at'))->dateTime()->sortable(),
        ])->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPolicies::route('/'),
            'create' => Pages\CreatePolicy::route('/create'),
            'edit' => Pages\EditPolicy::route('/{record}/edit'),
        ];
    }
}
