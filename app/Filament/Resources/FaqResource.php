<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FaqResource\Pages;
use App\Models\Faq;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FaqResource extends Resource
{
    protected static ?string $model = Faq::class;

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';

    public static function getNavigationGroup(): ?string { return __('admin.groups.content'); }
    public static function getNavigationLabel(): string { return __('admin.resources.faq.plural'); }
    public static function getModelLabel(): string { return __('admin.resources.faq.label'); }
    public static function getPluralModelLabel(): string { return __('admin.resources.faq.plural'); }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make(__('admin.sections.faq'))->schema([
                TextInput::make('category')->label(__('admin.fields.category'))->default('General')->required(),
                TextInput::make('sort_order')->label(__('admin.fields.sort_order'))->numeric()->default(0),
                TextInput::make('question')->label(__('admin.fields.question'))->required()->columnSpanFull(),
                TextInput::make('question_ar')->label(__('admin.fields.question_ar'))->columnSpanFull(),
                Textarea::make('answer')->label(__('admin.fields.answer'))->required()->rows(3)->columnSpanFull(),
                Textarea::make('answer_ar')->label(__('admin.fields.answer_ar'))->rows(3)->columnSpanFull(),
                Toggle::make('is_active')->label(__('admin.fields.is_active'))->default(true),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('category')->label(__('admin.fields.category'))->badge()->sortable(),
            TextColumn::make('question')->label(__('admin.fields.question'))->searchable()->limit(45),
            TextColumn::make('sort_order')->label(__('admin.fields.sort_order'))->sortable(),
            IconColumn::make('is_active')->label(__('admin.fields.is_active'))->boolean(),
        ])->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFaqs::route('/'),
            'create' => Pages\CreateFaq::route('/create'),
            'edit' => Pages\EditFaq::route('/{record}/edit'),
        ];
    }
}
