<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentResource\Pages;
use App\Filament\Resources\PaymentResource\RelationManagers;
use App\Models\Payment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?string $navigationGroup = 'Order Details';
    protected static ?string $navigationLabel = 'Payments';
    protected static ?int $navigationSort = 16;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Payment Information')
                ->schema([
                    Forms\Components\TextInput::make('order.order_number')
                        ->label('Order Number')
                        ->formatStateUsing(function ($state, Payment $record) {
                            return $record->order->order_number ?? 'N/A';
                        })
                        ->disabled(),
                    Forms\Components\TextInput::make('order.payment_method')
                        ->label('Payment Method')
                        ->formatStateUsing(function ($state, Payment $record) {
                            return $record->order->payment_method ?? 'N/A';
                        })
                        ->disabled(),
                    Forms\Components\TextInput::make('amount')
                        ->numeric()
                        ->disabled()
                        ->prefix('₹'),
                    Forms\Components\TextInput::make('status')
                        ->disabled(),
                ])
                ->columns(2),

                // Razorpay Details
                Forms\Components\Section::make('Razorpay Details')
                    ->schema([
                        Forms\Components\TextInput::make('razorpay_payment_id')
                            ->label('Payment ID'),
                        Forms\Components\TextInput::make('razorpay_order_id')
                            ->label('Order ID'),
                        Forms\Components\TextInput::make('razorpay_signature')
                            ->label('Signature'),
                    ])
                    ->visible(fn ($record) => $record->order->payment_method === 'razorpay'),

                // Card Details
                Forms\Components\Section::make('Card Details')
                    ->schema([
                        Forms\Components\TextInput::make('card_number')
                            ->label('Card Number')
                            ->formatStateUsing(fn ($state) => '**** **** **** ' . substr($state, -4)),
                        Forms\Components\TextInput::make('card_expiry')
                            ->label('Expiry Date'),
                    ])
                    ->visible(fn ($record) => $record->order->payment_method === 'card'),

                // COD doesn't need additional details
            ]);
    }


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order.order_number')
                    ->searchable()
                    ->label('Order Number'),
                Tables\Columns\BadgeColumn::make('order.payment_method')
                    ->label('Payment Method')
                    ->colors([
                        'secondary' => 'cod',
                        'primary' => 'card',
                        'success' => 'razorpay',
                    ])
                    ->formatStateUsing(fn ($state) => strtoupper($state)),
                Tables\Columns\TextColumn::make('amount')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'paid',
                        'danger' => 'failed',
                        'secondary' => 'refunded',
                    ]),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'failed' => 'Failed',
                        'refunded' => 'Refunded',
                    ]),
                Tables\Filters\SelectFilter::make('order.payment_method')
                    ->label('Payment Method')
                    ->options([
                        'cod' => 'COD',
                        'card' => 'Card',
                        'razorpay' => 'Razorpay',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([]);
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
            'index' => Pages\ListPayments::route('/'),
            'create' => Pages\CreatePayment::route('/create'),
            'edit' => Pages\EditPayment::route('/{record}/edit'),
        ];
    }
}
