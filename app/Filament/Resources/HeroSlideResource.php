<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HeroSlideResource\Pages;
use App\Models\HeroSlide;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HeroSlideResource extends Resource
{
    protected static ?string $model = HeroSlide::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): ?string
    {
        return __('admin.groups.marketing');
    }

    public static function getNavigationLabel(): string
    {
        return __('admin.resources.hero_slide.plural');
    }

    public static function getModelLabel(): string
    {
        return __('admin.resources.hero_slide.label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.resources.hero_slide.plural');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make(__('admin.sections.hero_image'))->schema([
                FileUpload::make('image')
                    ->label(__('admin.fields.upload_image'))
                    ->image()
                    ->disk('public')
                    ->directory('hero-slides')
                    ->imageEditor()
                    ->helperText(__('admin.helpers.hero_image'))
                    ->columnSpanFull(),
                TextInput::make('image_url')
                    ->label(__('admin.fields.image_url'))
                    ->url()
                    ->maxLength(500)
                    ->placeholder('https://images.unsplash.com/...')
                    ->columnSpanFull(),
                TextInput::make('image_alt_en')
                    ->label(__('admin.fields.image_alt_en'))
                    ->maxLength(255),
                TextInput::make('image_alt_ar')
                    ->label(__('admin.fields.image_alt_ar'))
                    ->maxLength(255)
                    ->extraAttributes(['dir' => 'rtl']),
            ])->columns(2),

            Section::make(__('admin.sections.hero_content'))->schema([
                TextInput::make('title_en')
                    ->label(__('admin.fields.title'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('title_ar')
                    ->label(__('admin.fields.title_ar'))
                    ->required()
                    ->maxLength(255)
                    ->extraAttributes(['dir' => 'rtl']),
                TextInput::make('tag_en')
                    ->label(__('admin.fields.tag_en'))
                    ->maxLength(120),
                TextInput::make('tag_ar')
                    ->label(__('admin.fields.tag_ar'))
                    ->maxLength(120)
                    ->extraAttributes(['dir' => 'rtl']),
                TextInput::make('offer_en')
                    ->label(__('admin.fields.offer_en'))
                    ->maxLength(255),
                TextInput::make('offer_ar')
                    ->label(__('admin.fields.offer_ar'))
                    ->maxLength(255)
                    ->extraAttributes(['dir' => 'rtl']),
                Textarea::make('subtitle_en')
                    ->label(__('admin.fields.subtitle_en'))
                    ->rows(2),
                Textarea::make('subtitle_ar')
                    ->label(__('admin.fields.subtitle_ar'))
                    ->rows(2)
                    ->extraAttributes(['dir' => 'rtl']),
            ])->columns(2),

            Section::make(__('admin.sections.hero_actions'))->schema([
                TextInput::make('cta_label_en')
                    ->label(__('admin.fields.cta_label_en'))
                    ->default('Shop Collection')
                    ->maxLength(120),
                TextInput::make('cta_label_ar')
                    ->label(__('admin.fields.cta_label_ar'))
                    ->default('تسوقي المجموعة')
                    ->maxLength(120)
                    ->extraAttributes(['dir' => 'rtl']),
                TextInput::make('cta_href')
                    ->label(__('admin.fields.cta_href'))
                    ->default('/products')
                    ->maxLength(255)
                    ->columnSpanFull(),
                TextInput::make('secondary_label_en')
                    ->label(__('admin.fields.secondary_label_en'))
                    ->maxLength(120),
                TextInput::make('secondary_label_ar')
                    ->label(__('admin.fields.secondary_label_ar'))
                    ->maxLength(120)
                    ->extraAttributes(['dir' => 'rtl']),
                TextInput::make('secondary_href')
                    ->label(__('admin.fields.secondary_href'))
                    ->maxLength(255)
                    ->columnSpanFull(),
                TextInput::make('badge_eyebrow_en')
                    ->label(__('admin.fields.badge_eyebrow_en'))
                    ->maxLength(120),
                TextInput::make('badge_eyebrow_ar')
                    ->label(__('admin.fields.badge_eyebrow_ar'))
                    ->maxLength(120)
                    ->extraAttributes(['dir' => 'rtl']),
                TextInput::make('badge_title_en')
                    ->label(__('admin.fields.badge_title_en'))
                    ->maxLength(120),
                TextInput::make('badge_title_ar')
                    ->label(__('admin.fields.badge_title_ar'))
                    ->maxLength(120)
                    ->extraAttributes(['dir' => 'rtl']),
                TextInput::make('badge_code')
                    ->label(__('admin.fields.badge_code'))
                    ->maxLength(60),
            ])->columns(2)->collapsed(),

            Section::make(__('admin.sections.status'))->schema([
                TextInput::make('sort_order')
                    ->label(__('admin.fields.sort_order'))
                    ->numeric()
                    ->integer()
                    ->default(0)
                    ->required(),
                Toggle::make('is_active')
                    ->label(__('admin.fields.is_active'))
                    ->default(true),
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
                ImageColumn::make('resolved_image')
                    ->label(__('admin.fields.image'))
                    ->height(56)
                    ->width(96),
                TextColumn::make('title_en')->label(__('admin.fields.title'))->searchable()->limit(35),
                TextColumn::make('title_ar')->label(__('admin.fields.title_ar'))->searchable()->limit(35),
                TextColumn::make('badge_code')->label(__('admin.fields.badge_code'))->badge()->placeholder('—'),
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
            'index' => Pages\ListHeroSlides::route('/'),
            'create' => Pages\CreateHeroSlide::route('/create'),
            'edit' => Pages\EditHeroSlide::route('/{record}/edit'),
        ];
    }
}
