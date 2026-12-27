<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AnnouncementResource\Pages;
use App\Models\Announcement;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AnnouncementResource extends Resource
{
    protected static ?string $model = Announcement::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';

    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): ?string
    {
        return __('admin.groups.marketing');
    }

    public static function getNavigationLabel(): string
    {
        return __('admin.resources.announcement.plural');
    }

    public static function getModelLabel(): string
    {
        return __('admin.resources.announcement.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.resources.announcement.plural');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make(__('admin.sections.announcement'))->schema([
                TextInput::make('text_en')
                    ->label(__('admin.fields.text_en'))
                    ->required()
                    ->maxLength(500)
                    ->helperText(__('admin.helpers.announcement_amount'))
                    ->columnSpanFull(),
                TextInput::make('text_ar')
                    ->label(__('admin.fields.text_ar'))
                    ->required()
                    ->maxLength(500)
                    ->extraAttributes(['dir' => 'rtl'])
                    ->columnSpanFull(),
                TextInput::make('link_url')
                    ->label(__('admin.fields.link_url'))
                    ->maxLength(255)
                    ->placeholder('/products'),
                TextInput::make('sort_order')
                    ->label(__('admin.fields.sort_order'))
                    ->numeric()
                    ->integer()
                    ->default(0)
                    ->required(),
                Toggle::make('is_active')
                    ->label(__('admin.fields.is_active'))
                    ->default(true)
                    ->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('sort_order')->label(__('admin.fields.sort_order'))->sortable(),
                TextColumn::make('text_en')->label(__('admin.fields.text_en'))->searchable()->limit(45),
                TextColumn::make('text_ar')->label(__('admin.fields.text_ar'))->searchable()->limit(45),
                TextColumn::make('link_url')->label(__('admin.fields.link_url'))->placeholder('—')->toggleable(),
                IconColumn::make('is_active')->label(__('admin.fields.is_active'))->boolean(),
                TextColumn::make('updated_at')->label(__('admin.fields.updated_at'))->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAnnouncements::route('/'),
            'create' => Pages\CreateAnnouncement::route('/create'),
            'edit' => Pages\EditAnnouncement::route('/{record}/edit'),
        ];
    }
}
