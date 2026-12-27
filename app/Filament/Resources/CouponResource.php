<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CouponResource\Pages;
use App\Models\Coupon;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CouponResource extends Resource
{
    protected static ?string $model = Coupon::class;

    protected static ?string $navigationIcon = 'heroicon-o-ticket';

    public static function getNavigationGroup(): ?string { return __('admin.groups.marketing'); }
    public static function getNavigationLabel(): string { return __('admin.resources.coupon.plural'); }
    public static function getModelLabel(): string { return __('admin.resources.coupon.label'); }
    public static function getPluralModelLabel(): string { return __('admin.resources.coupon.plural'); }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make(__('admin.sections.coupon_details'))->schema([
                TextInput::make('code')->label(__('admin.fields.code'))->required()->maxLength(50)->unique(ignoreRecord: true),
                TextInput::make('description')->label(__('admin.fields.description'))->maxLength(255),
                Select::make('type')->label(__('admin.fields.type'))->options(['percentage' => __('admin.coupon_types.percentage'), 'fixed' => __('admin.coupon_types.fixed')])->default('percentage')->required(),
                TextInput::make('value')->label(__('admin.fields.value'))->numeric()->minValue(0.01)->required(),
                TextInput::make('min_order_amount')->label(__('admin.fields.min_order_amount'))->numeric()->minValue(0)->default(0)->prefix('EGP'),
                TextInput::make('max_discount_amount')->label(__('admin.fields.max_discount_amount'))->numeric()->minValue(0)->prefix('EGP'),
                TextInput::make('usage_limit')->label(__('admin.fields.usage_limit'))->numeric()->integer()->minValue(1),
                TextInput::make('per_user_limit')->label(__('admin.fields.per_user_limit'))->numeric()->integer()->minValue(1),
                DateTimePicker::make('starts_at')->label(__('admin.fields.starts_at')),
                DateTimePicker::make('expires_at')->label(__('admin.fields.expires_at')),
                Toggle::make('is_active')->label(__('admin.fields.is_active'))->default(true),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('code')->label(__('admin.fields.code'))->searchable()->sortable()->copyable(),
            TextColumn::make('type')->label(__('admin.fields.type'))->formatStateUsing(fn (string $state) => __('admin.coupon_types.'.$state))->badge(),
            TextColumn::make('value')->label(__('admin.fields.value'))->sortable(),
            TextColumn::make('min_order_amount')->label(__('admin.fields.min_order_amount'))->money('EGP'),
            TextColumn::make('used_count')->label(__('admin.fields.used_count'))->sortable(),
            TextColumn::make('usage_limit')->label(__('admin.fields.usage_limit'))->placeholder('∞'),
            TextColumn::make('expires_at')->label(__('admin.fields.expires_at'))->dateTime()->placeholder('—'),
            IconColumn::make('is_active')->label(__('admin.fields.is_active'))->boolean(),
        ])->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCoupons::route('/'),
            'create' => Pages\CreateCoupon::route('/create'),
            'edit' => Pages\EditCoupon::route('/{record}/edit'),
        ];
    }
}
