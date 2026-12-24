<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Forms\Set;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;
    protected static ?string $navigationIcon = 'heroicon-o-squares-plus';
    protected static ?int $navigationSort = 4;
    protected static ?string $navigationLabel = 'Beauty Products';
    protected static ?string $modelLabel = 'Beauty Product';
    protected static ?string $pluralModelLabel = 'Beauty Products';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Group::make()->schema([
                Section::make('Product Information')->schema([
                    TextInput::make('name')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (string $operation, $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                    TextInput::make('slug')
                        ->required()
                        ->maxLength(255)
                        ->disabled()
                        ->dehydrated()
                        ->unique(Product::class, 'slug', ignoreRecord: true),
                    MarkdownEditor::make('descriptian')
                        ->label('Product description')
                        ->columnSpanFull(),
                ])->columns(2),
                Section::make('Product Images')->schema([
                    FileUpload::make('images')
                        ->multiple()
                        ->image()
                        ->directory('products')
                        ->maxFiles(8)
                        ->reorderable()
                        ->required(),
                ]),
                Section::make('Beauty Details')->schema([
                    TextInput::make('size')->label('Size / Volume')->maxLength(100),
                    Select::make('skin_type')->options([
                        'all' => 'All skin types',
                        'normal' => 'Normal',
                        'dry' => 'Dry',
                        'oily' => 'Oily',
                        'combination' => 'Combination',
                        'sensitive' => 'Sensitive',
                    ])->searchable(),
                    Select::make('hair_type')->options([
                        'all' => 'All hair types',
                        'straight' => 'Straight',
                        'wavy' => 'Wavy',
                        'curly' => 'Curly',
                        'coily' => 'Coily',
                        'dry' => 'Dry',
                        'oily' => 'Oily',
                    ])->searchable(),
                    Textarea::make('ingredients')->rows(3)->columnSpanFull(),
                    Textarea::make('usage_instructions')->rows(3)->columnSpanFull(),
                    Textarea::make('warnings')->rows(3)->columnSpanFull(),
                ])->columns(2),
            ])->columnSpan(2),
            Group::make()->schema([
                Section::make('Pricing & Inventory')->schema([
                    TextInput::make('price')->numeric()->prefix('EGP')->required()->minValue(0),
                    TextInput::make('in_stock')->label('Stock quantity')->numeric()->integer()->minValue(0)->required()->default(0),
                    TextInput::make('sku')->maxLength(100)->unique(ignoreRecord: true),
                    TextInput::make('barcode')->maxLength(100),
                    DatePicker::make('expiry_date')->label('Expiry date')->native(false),
                ]),
                Section::make('Catalog')->schema([
                    Select::make('category_id')->required()->searchable()->preload()->relationship('category', 'name'),
                    Select::make('brand_id')->required()->searchable()->preload()->relationship('brand', 'name'),
                ]),
                Section::make('Visibility')->schema([
                    Toggle::make('is_active')->label('Active')->default(true)->required(),
                    Toggle::make('is_featured')->label('Featured')->default(false),
                    Toggle::make('on_sale')->label('On sale')->default(false),
                ]),
            ])->columnSpan(1),
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('sku')->searchable()->toggleable(),
                TextColumn::make('category.name')->searchable(),
                TextColumn::make('brand.name')->searchable(),
                TextColumn::make('price')->money('EGP')->sortable(),
                TextColumn::make('in_stock')->label('Stock')->sortable()->badge()->color(fn (int $state): string => $state === 0 ? 'danger' : ($state <= 5 ? 'warning' : 'success')),
                TextColumn::make('expiry_date')->date()->sortable()->placeholder('—')->toggleable(),
                IconColumn::make('is_active')->boolean(),
                IconColumn::make('is_featured')->boolean(),
                IconColumn::make('on_sale')->boolean(),
                TextColumn::make('created_at')->dateTime()->sortable()->toggleable(),
            ])
            ->filters([
                SelectFilter::make('category')->relationship('category', 'name'),
                SelectFilter::make('brand')->relationship('brand', 'name'),
                SelectFilter::make('is_active')->options([1 => 'Active', 0 => 'Inactive']),
                SelectFilter::make('stock_level')->label('Stock level')->options(['out' => 'Out of stock', 'low' => 'Low stock (1–5)', 'available' => 'Available (6+)'])->query(fn ($query, array $data) => match ($data['value'] ?? null) { 'out' => $query->where('in_stock', 0), 'low' => $query->whereBetween('in_stock', [1, 5]), 'available' => $query->where('in_stock', '>', 5), default => $query }),
                Filter::make('expiring_soon')->label('Expiring within 90 days')->query(fn ($query) => $query->whereNotNull('expiry_date')->whereBetween('expiry_date', [now()->toDateString(), now()->addDays(90)->toDateString()])),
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

    public static function getRelations(): array
    {
        return [];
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
