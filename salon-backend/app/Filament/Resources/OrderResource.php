<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use App\Models\OrderItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationGroup = 'Order Details';
    protected static ?string $navigationLabel = 'Orders';

    protected static ?int $navigationSort = 15;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Order Details')
                ->schema([
                    Forms\Components\TextInput::make('order_number')
                        ->disabled(),
                    Forms\Components\Select::make('status')
                        ->options(Order::STATUSES)
                        ->disabled(),
                    Forms\Components\TextInput::make('payment_method')
                        ->disabled(),
                    Forms\Components\TextInput::make('sub_total')
                        ->numeric()
                        ->disabled()
                        ->label('Sub Total')
                        ->prefix('₹'),
                        // Forms\Components\TextInput::make('promoCode.code')
                        // ->disabled()
                        // ->label('Promo Code')
                        // ->getStateUsing(function ($record) {
                        //     return $record->promoCode?->code ?? 'N/A';
                        // }),
                        Forms\Components\TextInput::make('product.name')
                        ->disabled()
                        ->label('Promo Code')
                        ->formatStateUsing(function ($state, Order $record) {
                            return $record->promoCode->code ?? 'N/A';
                        }),
                        Forms\Components\TextInput::make('discount_amount')
                        ->disabled()
                        ->label('Discount')
                        ->prefix('₹')
                        ->formatStateUsing(function ($state, Order $record) {
                            if (!$record->promoCode) return 0;
                    
                            if ($record->promoCode->type === 'percentage') {
                                return number_format(($record->sub_total * $record->promoCode->value) / 100, 2);
                            }
                    
                            return number_format($record->promoCode->value, 2);
                        }),
                    Forms\Components\TextInput::make('total')
                        ->numeric()
                        ->disabled()
                        ->prefix('₹'),
                        Forms\Components\TextInput::make('payment.status')
                        ->disabled()
                        ->label('Payment Status')
                        ->formatStateUsing(function ($state, Order $record) {
                            return $record->payment->status ?? 'N/A';
                        }),
                        
                ])
                ->columns(2),
                
                Forms\Components\Section::make('Order Items')
                    ->schema([
                        Forms\Components\Repeater::make('orderItems')
                            ->relationship()
                            ->schema([
                    Forms\Components\TextInput::make('product.name')
                        ->disabled()
                        ->label('Product Name')
                        ->formatStateUsing(function ($state, OrderItem $record) {
                            return $record->product->name ?? 'Product Deleted';
                        }),
                                Forms\Components\TextInput::make('quantity')
                                    ->numeric()
                                    ->disabled(),
                                Forms\Components\Select::make('item_status')
                                    ->options(OrderItem::STATUSES)
                                    ->required()
                                    ->reactive(),
                                Forms\Components\DatePicker::make('expected_delivery_date')
                                    ->required(),
                            ])
                            ->columns(4)
                            ->disableItemCreation()
                            ->disableItemDeletion()
                    ])
            ]);

    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customer.name')
                    ->label('Customer'),
                TextColumn::make('payment_method')
                    ->label('Payment'),
                    TextColumn::make('payment.status')
                    ->label('Payment'),    
                BadgeColumn::make('status')
                    ->colors(Order::STATUS_COLORS),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
    public static function getEloquentQuery(): Builder
{
    return parent::getEloquentQuery()
        ->with(['orderItems.product','promoCode','payment']); // Eager load relationships
}

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
