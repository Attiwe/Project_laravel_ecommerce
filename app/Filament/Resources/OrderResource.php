<?php

 namespace App\Filament\Resources;
 use App\Filament\Resources\OrderResource\Pages;
 
 use App\Filament\Resources\OrderResource\RelationManagers\AddressRelationManager;
use App\Models\Order;
use App\Models\Product;
use Collator;
use Filament\Forms;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Select;
use Filament\Forms\Set;
use Filament\Forms\Get;
use Illuminate\Support\Number;
 
 class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag' ;
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Group::make()->schema([
                    Section::make('Order Informatian')->schema([
                       Select::make('user_id') 
                       ->relationship('user' ,'name')
                       ->searchable()
                       ->required()
                       ->preload(),
                     
                       Select::make('payment_method')    
                        ->options([
                            'cod'    => 'cash on delivery',  
                            
                        ])
                        ->required(),
                        Select::make('payment_status')
                        ->options
                        ([
                            'paid'   => 'Paid', 
                            'pending'=> 'Pending',  
                            'failed' => 'Failed' ,
                        ])
                        ->default('pending')
                        ->required(),

                        ToggleButtons::make('status')
                        ->required()
                        ->inline()
                        ->default('new')
                        ->options([
                          'new'        => 'New',
                          'processing' => 'Processing',
                          'shipped'    => 'Shipped',
                          'deliverd'   => 'Delivered',
                          'canceled'   => 'Cancelled',  
                         ])
                         ->colors([
                          'new'        => 'info',
                          'processing' => 'warning',
                          'shipped'    => 'success',
                          'deliverd'   => 'primary',
                          'canceled'   => 'danger',
                         ])
                         ->icons([
                            'new'        => 'heroicon-m-plus',
                          'processing' => 'heroicon-m-arrow-path',
                          'shipped'    => 'heroicon-m-truck',
                          'deliverd'   => 'heroicon-m-check-badge',
                          'canceled'   => 'heroicon-m-x-circle',
                         ]),
                         
                         Select::make('currency')
                         ->required()
                         ->default('EGP')
                         ->options([
                            'EGP'  =>'EGP',
                            'usd'    =>'USD',
                            
                         ]),
                          
                         Select::make('shiping_method')    
                         ->required()
                         ->options([
                            'none' => 'Not specified',
                            'standard' => 'Standard delivery',
                            'express' => 'Express delivery',
                            'pickup' => 'Store pickup'
                         ]),
                        Textarea::make('notes')
                       ->columnSpanFull(),

                   
                ])->columns(2),

                Section::make('Order Items')->schema([
                    Repeater::make('items')  
                    ->relationship()
                    ->schema([
                        Select::make('product_id')
                        ->relationship('product', 'name')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->distinct()
                         ->columnSpan(4)
                        ->reactive()
                        ->afterStateUpdated(function ($state, Set $set, Get $get) {
                            $price = (float) (Product::find($state)?->price ?? 0);
                            $set('unit_amount', $price);
                            $set('total_amount', $price * max(1, (int) ($get('quantity') ?? 1)));
                        }),
                        
                        TextInput::make('quantity')     
                        ->numeric()
                        ->minValue(1)
                        ->default(1)
                        ->required()
                        ->columnSpan(3)
                        ->reactive()
                        ->afterStateUpdated(fn($state, Set $set, Get $get) => 
                        $set('total_amount', $state * $get('unit_amount'))  ),                        

                        TextInput::make('unit_amount')
                        ->numeric()
                        ->required()
                        ->disabled() 
                        ->dehydrated()
                        ->columnSpan(3),
                        
                        TextInput::make('total_amount')
                        ->numeric()
                        ->disabled()
                        ->dehydrated()
                        ->required()
                         ->columnSpan(2)
                        
                    ])->columns(12),
                        ]) ,
  
                        Section::make()->schema([ 
                        Placeholder::make('groud_total_placeholder')
                        ->label(' Mony Totals ')
                        ->content(function(Get $get, Set $set) {
                            $total = 0;

                             if (!$repeaters = $get('items')) {
                                return $total;  
                            }

                             foreach($repeaters as $key => $repeater) {
                                
 
                                $total += $get("items.{$key}.total_amount");
                            }
                            $set('grand_total' , $total );   
                            return Number::currency($total, 'EGP' );    
                        }),
                        Hidden::make('grand_total') 
                        ->default(0)

                        ])
                         ])->columnSpanFull(),


    ]); 
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                 TextColumn::make('user.name') 
                 ->label('العميل')
                 ->searchable()
                 ->sortable(),

                 // ─── رقم هاتف العميل (مهم لتأكيد الطلب بالواتساب) ───
                 TextColumn::make('address.phone')
                 ->label('📞 رقم الهاتف')
                 ->searchable()
                 ->copyable()
                 ->copyMessage('تم نسخ الرقم!')
                 ->placeholder('—'),

                 TextColumn::make('grand_total') 
                 ->label('الإجمالي')
                 ->numeric()
                 ->sortable()
                 ->money('EGP'),
                 
                 TextColumn::make('payment_method') 
                 ->label('طريقة الدفع')
                 ->searchable()
                 ->sortable()
                 ->badge()
                 ->color(fn (string $state): string => match ($state) {
                     'cod'    => 'warning',
                     'stripe' => 'info',
                     default  => 'gray',
                 }),

                 TextColumn::make('payment_status')
                 ->label('حالة الدفع')
                 ->searchable()
                 ->sortable()
                 ->badge()
                 ->color(fn (string $state): string => match ($state) {
                     'paid'    => 'success',
                     'pending' => 'warning',
                     'failed'  => 'danger',
                     default   => 'gray',
                 }),
                
                
                
                SelectColumn::make('status')
                // ->disabled()
                ->options([
                    'new'        => 'New',
                    'processing' => 'Processing',
                    'shipped'    => 'Shipped',
                    'delivered'  => 'Delivered',
                    'canceled'   => 'Cancelled',  
                ])
                ->sortable()
                ->searchable(),
                
             

                TextColumn::make('updated_at')
                ->dateTime()
                ->sortable()
                ->toggleable(),
                
                TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable()
                
                ])
                ->filters([
                    // فلتر حالة الطلب — سهّل العثور على الطلبات الجديدة
                    SelectFilter::make('status')
                        ->label('حالة الطلب')
                        ->options([
                            'new'        => '🆕 جديد',
                            'processing' => '⚙️ قيد التأكيد',
                            'shipped'    => '🚚 تم الشحن',
                            'deliverd'   => '✅ تم التسليم',
                            'canceled'   => '❌ ملغي',
                        ]),

                    // فلتر حالة الدفع
                    SelectFilter::make('payment_status')
                        ->label('حالة الدفع')
                        ->options([
                            'pending' => '⏳ في انتظار التأكيد',
                            'paid'    => '✅ مدفوع',
                            'failed'  => '❌ فشل',
                        ]),
            ])
            ->actions([

                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\DeleteAction::make(),
                    Tables\Actions\EditAction::make(), 
                    ])

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }


 
    public static function getNavigationBadge() :?string{  //code spasheal cunter Number 
        return static::getModel()::count();
    } 
     
    public static function getNavigationBadgeColor() : string|array|null{
        return static::getModel()::count() >10 ? 'danger' : 'success';
    }



    public static function getRelations(): array
    {
        return [
            AddressRelationManager::class
        ];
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


