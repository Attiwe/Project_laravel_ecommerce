<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers\AddressRelationManager;
use App\Models\Order;
use App\Models\Product;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Number;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): ?string { return __('admin.groups.sales'); }
    public static function getNavigationLabel(): string { return __('admin.resources.order.plural'); }
    public static function getModelLabel(): string { return __('admin.resources.order.label'); }
    public static function getPluralModelLabel(): string { return __('admin.resources.order.plural'); }

    protected static function statusOptions(): array
    {
        return [
            Order::STATUS_NEW => __('admin.statuses.new'),
            Order::STATUS_PROCESSING => __('admin.statuses.processing'),
            Order::STATUS_SHIPPED => __('admin.statuses.shipped'),
            Order::STATUS_DELIVERED => __('admin.statuses.deliverd'),
            Order::STATUS_CANCELED => __('admin.statuses.canceled'),
        ];
    }

    protected static function paymentMethodOptions(): array
    {
        return [
            'cod' => __('admin.payment_methods.cod'),
            'stripe' => __('admin.payment_methods.stripe'),
            'paymob' => __('admin.payment_methods.paymob'),
            'fawry' => __('admin.payment_methods.fawry'),
        ];
    }

    protected static function paymentStatusOptions(): array
    {
        return [
            'pending' => __('admin.statuses.pending'),
            'paid' => __('admin.statuses.paid'),
            'failed' => __('admin.statuses.failed'),
        ];
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Group::make()->schema([
                Section::make(__('admin.sections.order_info'))->schema([
                    Select::make('user_id')->label(__('admin.fields.customer'))->relationship('user', 'name')->searchable()->required()->preload(),
                    Select::make('payment_method')->label(__('admin.fields.payment_method'))->options(self::paymentMethodOptions())->default('cod')->required(),
                    Select::make('payment_status')->label(__('admin.fields.payment_status'))->options(self::paymentStatusOptions())->default('pending')->required(),
                    TextInput::make('payment_reference')->label(__('admin.fields.payment_reference'))->maxLength(150),
                    ToggleButtons::make('status')->label(__('admin.fields.status'))->required()->inline()->default(Order::STATUS_NEW)->options(self::statusOptions())->colors([
                        Order::STATUS_NEW => 'info',
                        Order::STATUS_PROCESSING => 'warning',
                        Order::STATUS_SHIPPED => 'primary',
                        Order::STATUS_DELIVERED => 'success',
                        Order::STATUS_CANCELED => 'danger',
                    ])->columnSpanFull(),
                    Select::make('currency')->label(__('admin.fields.currency'))->required()->default('EGP')->options(['EGP' => 'EGP', 'USD' => 'USD']),
                    Select::make('shipping_zone_id')->label(__('admin.fields.shipping_zone'))->relationship('shippingZone', 'governorate')->searchable()->preload(),
                    TextInput::make('shipping_amount')->label(__('admin.fields.shipping_amount'))->numeric()->default(0)->prefix('EGP'),
                    TextInput::make('shiping_method')->label(__('admin.fields.shipping_method'))->default('standard'),
                    TextInput::make('coupon_code')->label(__('admin.fields.coupon_code'))->maxLength(50),
                    TextInput::make('discount_amount')->label(__('admin.fields.discount_amount'))->numeric()->default(0)->prefix('EGP'),
                    Textarea::make('notes')->label(__('admin.fields.notes'))->columnSpanFull(),
                ])->columns(2),

                Section::make(__('admin.sections.order_items'))->schema([
                    Repeater::make('items')->relationship()->schema([
                        Select::make('product_id')->label(__('admin.fields.product'))->relationship('product', 'name')->searchable()->preload()->required()->distinct()->columnSpan(4)->reactive()
                            ->afterStateUpdated(function ($state, Set $set) {
                                $price = Product::find($state)?->effective_price ?? 0;
                                $set('unit_amount', $price);
                                $set('total_amount', $price);
                            }),
                        TextInput::make('quantity')->label(__('admin.fields.quantity'))->numeric()->minValue(1)->default(1)->required()->columnSpan(3)->reactive()
                            ->afterStateUpdated(fn ($state, Set $set, Get $get) => $set('total_amount', (float) $state * (float) $get('unit_amount'))),
                        TextInput::make('unit_amount')->label(__('admin.fields.unit_amount'))->numeric()->required()->disabled()->dehydrated()->columnSpan(3),
                        TextInput::make('total_amount')->label(__('admin.fields.total_amount'))->numeric()->dehydrated()->required()->columnSpan(2),
                    ])->columns(12),
                ]),

                Section::make(__('admin.sections.totals'))->schema([
                    Placeholder::make('grand_total_placeholder')->label(__('admin.fields.grand_total'))->content(function (Get $get, Set $set) {
                        $subtotal = 0;
                        foreach ($get('items') ?? [] as $key => $repeater) {
                            $subtotal += (float) ($get("items.{$key}.total_amount") ?? 0);
                        }
                        $total = max(0, $subtotal - (float) ($get('discount_amount') ?? 0) + (float) ($get('shipping_amount') ?? 0));
                        $set('subtotal', $subtotal);
                        $set('grand_total', $total);

                        return Number::currency($total, 'EGP');
                    }),
                    Hidden::make('subtotal')->default(0),
                    Hidden::make('grand_total')->default(0),
                ]),
            ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('id')->label(__('admin.fields.id'))->sortable(),
                TextColumn::make('user.name')->label(__('admin.fields.customer'))->searchable()->sortable(),
                TextColumn::make('address.phone')->label(__('admin.fields.phone'))->searchable()->copyable()->placeholder('—'),
                TextColumn::make('address.state')->label(__('admin.fields.governorate'))->searchable()->toggleable(),
                TextColumn::make('grand_total')->label(__('admin.fields.grand_total'))->money('EGP')->sortable(),
                TextColumn::make('payment_method')->label(__('admin.fields.payment_method'))->formatStateUsing(fn (string $state) => __('admin.payment_methods.'.$state))->badge(),
                TextColumn::make('payment_status')->label(__('admin.fields.payment_status'))->formatStateUsing(fn (string $state) => __('admin.statuses.'.$state))->badge(),
                SelectColumn::make('status')->label(__('admin.fields.status'))->options(self::statusOptions())->sortable(),
                TextColumn::make('created_at')->label(__('admin.fields.created_at'))->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label(__('admin.fields.status'))->options(self::statusOptions()),
                SelectFilter::make('payment_status')->label(__('admin.fields.payment_status'))->options(self::paymentStatusOptions()),
                SelectFilter::make('payment_method')->label(__('admin.fields.payment_method'))->options(self::paymentMethodOptions()),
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
        return (string) static::getModel()::where('status', Order::STATUS_NEW)->count();
    }

    public static function getRelations(): array
    {
        return [AddressRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'view' => Pages\ViewOrder::route('/{record}'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
