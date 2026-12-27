<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-squares-plus';

    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): ?string { return __('admin.groups.catalog'); }
    public static function getNavigationLabel(): string { return __('admin.resources.product.plural'); }
    public static function getModelLabel(): string { return __('admin.resources.product.label'); }
    public static function getPluralModelLabel(): string { return __('admin.resources.product.plural'); }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Group::make()->schema([
                    Section::make(__('admin.sections.product_info'))->schema([
                        TextInput::make('name')->label(__('admin.fields.name'))->required()->maxLength(255)->live(onBlur: true)
                            ->afterStateUpdated(fn (string $operation, $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                        TextInput::make('slug')->label(__('admin.fields.slug'))->required()->maxLength(255)->unique(Product::class, 'slug', ignoreRecord: true),
                        TextInput::make('sku')->label(__('admin.fields.sku'))->maxLength(100)->unique(Product::class, 'sku', ignoreRecord: true),
                        TextInput::make('barcode')->label(__('admin.fields.barcode'))->maxLength(100),
                        TextInput::make('size')->label(__('admin.fields.size'))->maxLength(60),
                        MarkdownEditor::make('descriptian')->label(__('admin.fields.description'))->columnSpanFull()->fileAttachmentsDirectory('products'),
                    ])->columns(2),

                    Section::make(__('admin.sections.cosmetics_details'))->schema([
                        Select::make('skin_type')->label(__('admin.fields.skin_type'))->options(config('cosmetics.skin_types', []))->searchable()->nullable(),
                        Select::make('hair_type')->label(__('admin.fields.hair_type'))->options(config('cosmetics.hair_types', []))->searchable()->nullable(),
                        Select::make('concerns')->label(__('admin.fields.concerns'))->relationship('concerns', 'name')->multiple()->preload()->searchable()->columnSpanFull(),
                        Textarea::make('ingredients')->label(__('admin.fields.ingredients'))->rows(3)->columnSpanFull(),
                        Textarea::make('usage_instructions')->label(__('admin.fields.usage_instructions'))->rows(3)->columnSpanFull(),
                        Textarea::make('warnings')->label(__('admin.fields.warnings'))->rows(2)->columnSpanFull(),
                    ])->columns(2),

                    Section::make(__('admin.sections.product_images'))->schema([
                        FileUpload::make('images')->label(__('admin.fields.images'))->multiple()->image()->directory('products')->maxFiles(8)->reorderable(),
                    ]),
                ])->columnSpan(2),

                Group::make()->schema([
                    Section::make(__('admin.sections.pricing'))->schema([
                        TextInput::make('original_price')->label(__('admin.fields.original_price'))->numeric()->minValue(0)->prefix('EGP')->required(),
                        TextInput::make('selling_price')->label(__('admin.fields.selling_price'))->numeric()->minValue(0)->prefix('EGP')->required(),
                        TextInput::make('discount_percentage')->label(__('admin.fields.discount_percentage'))->numeric()->disabled()->dehydrated()->suffix('%')->helperText(__('admin.helpers.discount_auto')),
                        TextInput::make('price')->label(__('admin.fields.display_price'))->numeric()->prefix('EGP')->disabled()->dehydrated(),
                    ]),

                    Section::make(__('admin.sections.inventory'))->schema([
                        TextInput::make('in_stock')->label(__('admin.fields.in_stock'))->numeric()->integer()->minValue(0)->default(0)->required(),
                        TextInput::make('low_stock_threshold')->label(__('admin.fields.low_stock_threshold'))->numeric()->integer()->minValue(0)->default(5)->required(),
                    ]),

                    Section::make(__('admin.sections.association'))->schema([
                        Select::make('category_id')->label(__('admin.fields.category'))->required()->searchable()->preload()->relationship('category', 'name'),
                        Select::make('brand_id')->label(__('admin.fields.brand'))->required()->searchable()->preload()->relationship('brand', 'name'),
                    ]),

                    Section::make(__('admin.sections.status'))->schema([
                        Toggle::make('is_active')->label(__('admin.fields.is_active'))->default(true),
                        Toggle::make('is_featured')->label(__('admin.fields.is_featured'))->default(false),
                        Toggle::make('is_trending')->label(__('admin.fields.is_trending'))->default(false),
                        Toggle::make('is_daily_essential')->label(__('admin.fields.is_daily_essential'))->default(false),
                        Toggle::make('on_sale')->label(__('admin.fields.on_sale'))->default(false),
                    ]),
                ])->columnSpan(1),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('images')->label(__('admin.fields.image'))->circular()->limit(1),
                TextColumn::make('name')->label(__('admin.fields.name'))->searchable()->sortable()->limit(35),
                TextColumn::make('sku')->label(__('admin.fields.sku'))->searchable()->toggleable(),
                TextColumn::make('category.name')->label(__('admin.fields.category'))->sortable()->searchable(),
                TextColumn::make('brand.name')->label(__('admin.fields.brand'))->sortable()->searchable(),
                TextColumn::make('selling_price')->label(__('admin.fields.price'))->money('EGP')->sortable(),
                TextColumn::make('discount_percentage')->label(__('admin.fields.discount_percentage'))->suffix('%')->badge()->color(fn ($state) => (float) $state > 0 ? 'success' : 'gray')->toggleable(),
                TextColumn::make('in_stock')->label(__('admin.fields.in_stock'))->sortable()->badge()->color(fn (Product $record): string => $record->isOutOfStock() ? 'danger' : ($record->isLowStock() ? 'warning' : 'success')),
                IconColumn::make('is_active')->label(__('admin.fields.is_active'))->boolean(),
                IconColumn::make('is_featured')->label(__('admin.fields.is_featured'))->boolean()->toggleable(),
                IconColumn::make('is_trending')->label(__('admin.fields.is_trending'))->boolean()->toggleable(),
                IconColumn::make('is_daily_essential')->label(__('admin.fields.is_daily_essential'))->boolean()->toggleable(),
            ])
            ->filters([
                SelectFilter::make('category')->label(__('admin.fields.category'))->relationship('category', 'name'),
                SelectFilter::make('brand')->label(__('admin.fields.brand'))->relationship('brand', 'name'),
                SelectFilter::make('skin_type')->label(__('admin.fields.skin_type'))->options(config('cosmetics.skin_types', [])),
                SelectFilter::make('hair_type')->label(__('admin.fields.hair_type'))->options(config('cosmetics.hair_types', [])),
                Filter::make('low_stock')->label(__('admin.filters.low_stock'))->query(fn (Builder $query) => $query->lowStock()),
                Filter::make('out_of_stock')->label(__('admin.filters.out_of_stock'))->query(fn (Builder $query) => $query->outOfStock()),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getNavigationBadge(): ?string
    {
        $lowCount = static::getModel()::query()->lowStock()->count();

        return $lowCount > 0 ? __('admin.badges.low', ['count' => $lowCount]) : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
