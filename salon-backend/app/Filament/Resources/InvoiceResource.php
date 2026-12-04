<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InvoiceResource\Pages;
use App\Filament\Resources\InvoiceResource\RelationManagers;
use App\Models\Appointment;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Invoice;
use App\Filament\Resources\Hidden;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Table\EloquentQuery;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Actions;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Bookings';
    protected static ?string $navigationLabel = 'Invoices';

    protected static ?int $navigationSort = 8;
    

    

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Invoice Details')
                    ->schema([
                        TextInput::make('invoice_number')
                            ->label('Invoice Number')
                            ->default(fn() => 'INV-' . now()->timestamp)
                            ->disabled()
                            ->dehydrated(),
    
                                Select::make('appointment_id')
                                ->label('Select Appointment')
                                ->searchable() // Add search functionality
                                ->preload()
                                ->relationship(
                                    name: 'appointment',
                                    titleAttribute: 'appointment_id',
                                    modifyQueryUsing: fn ($query) => $query->whereDoesntHave('invoice')
                                    ->whereIn('status', ['confirmed', 'completed']) 
                                )
                                ->getOptionLabelFromRecordUsing(fn(Appointment $record) => $record->appointment_id)
                                ->required()
                                ->live()
                                ->afterStateUpdated(function (Set $set, Get $get, ?string $state) {
                                    if (!$state) {
                                        $set('loading', false);
                                        return;
                                    }
                            
                                    // Start loading
                                    $set('loading', true);
                                    $set('customer_name', 'Loading...');
                                    $set('services', []);
                                    $set('subtotal', 0);
                                    $set('total_amount', 0);
                            
                                    // Fetch appointment details
                                    $appointment = Appointment::find($state);
                            
                                    if (!$appointment) {
                                        $set('loading', false);
                                        return;
                                    }
                            
                                    // Get services
                                    $services = $appointment->services->map(fn ($service) => [
                                        'service_name' => $service->title,
                                        'price' => $service->price,
                                    ])->toArray();
                            
                                    // Calculate subtotal
                                    $subtotal = collect($services)->sum('price');
                            
                                    // Calculate total amount
                                    $total = max(0, floatval($subtotal) - floatval($get('discount', 0)) + floatval($get('tax_amount', 0)));
                            
                                    // Update fields
                                    $set('services', $services);
                                    $set('subtotal', $subtotal);
                                    $set('total_amount', $total);
                                    $set('customer_name', $appointment->customer?->name ?? 'No Customer');
                            
                                    // Stop loading
                                    $set('loading', false);
                                    static::updateAppointmentDetails($set, $get, $state);
                                })
                                ->afterStateHydrated(function (Set $set, Get $get, $state) {
                                    static::updateAppointmentDetails($set, $get, $state);
                                }),
                            
    
                        TextInput::make('customer_name')
                            ->label('Customer')
                            ->disabled()
                            ->dehydrated()
                            ->placeholder(fn(Get $get) => $get('loading') ? 'Loading...' : 'Select an appointment'),
    
                       
    
                        Placeholder::make('loading_message')
                            ->label('Fetching Data...')
                            ->content(fn(Get $get) => $get('loading') ? 'Fetching appointment details...' : '')
                            ->hidden(fn(Get $get) => !$get('loading')),
                    ])
                    ->columns(2),
    
                Section::make('Services & Charges')
                    ->schema([
                        Repeater::make('services')
                            ->label('Selected Services')
                            ->schema([
                                TextInput::make('service_name')
                                    ->label('Service Name')
                                    ->disabled(),
    
                                TextInput::make('price')
                                    ->label('Price')
                                    ->numeric()
                                    ->disabled(),
                            ])
                            ->columns(2)
                            ->dehydrated()
                            ->disableItemCreation()
                            ->disableItemDeletion()
                    ]),
    
                Section::make('Amount Details')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('subtotal')
                                    ->label('Subtotal')
                                    ->numeric()
                                    ->dehydrated()
                                    ->readOnly(),
    
                                    TextInput::make('discount')
                                    ->label('Discount')
                                    ->numeric()
                                    ->default(0)
                                    ->reactive()
                                    ->debounce(300)
                                    ->afterStateUpdated(fn (Set $set, Get $get) => 
                                        $set('total_amount', max(0, floatval($get('subtotal') ?? 0) - floatval($get('discount') ?? 0) + floatval($get('tax_amount') ?? 0)))
                            ),
    
                            TextInput::make('tax_amount')
                            ->label('Tax Amount')
                            ->numeric()
                            ->default(0)
                            ->reactive()
                            ->debounce(300)
                            ->afterStateUpdated(fn (Set $set, Get $get) =>
                                $set('total_amount', max(
                                    0,
                                    floatval($get('subtotal') ?? 0) - floatval($get('discount') ?? 0) + floatval($get('tax_amount') ?? 0)
                                ))
                                ),
    
                                TextInput::make('total_amount')
                                    ->label('Total Amount')
                                    ->numeric()
                                    ->dehydrated()
                                    ->readOnly(),
                            ]),
                    ]),
    
                Section::make('Payment Details')
                    ->schema([
                        DatePicker::make('payment_date')
                            ->label('Payment Date')
                            ->required(),
    
                        Select::make('payment_mode')
                            ->label('Payment Mode')
                            ->options([
                                'cash' => 'Cash',
                                'credit_card' => 'Credit Card',
                                'upi' => 'UPI',
                                'bank_transfer' => 'Bank Transfer',
                            ])
                            ->required(),
    
                        TextInput::make('transaction_id')
                            ->label('Transaction ID')
                            ->nullable(),
                    ]),
            ]);
    }
    protected static function updateAppointmentDetails(Set $set, Get $get, ?string $state): void
{
    if (!$state) {
        $set('loading', false);
        return;
    }

    $set('loading', true);
    $set('customer_name', 'Loading...');
    $set('services', []);
    $set('subtotal', 0);
    $set('total_amount', 0);

    $appointment = Appointment::find($state);

    if (!$appointment) {
        $set('loading', false);
        return;
    }

    $services = $appointment->services->map(fn ($service) => [
        'service_name' => $service->title,
        'price' => $service->price,
    ])->toArray();

    $subtotal = collect($services)->sum('price');
    $total = max(0, floatval($subtotal) - floatval($get('discount', 0)) + floatval($get('tax_amount', 0)));
    
    $set('services', $services);
    $set('subtotal', $subtotal);
    $set('total_amount', $total);
    $set('customer_name', $appointment->customer?->name ?? 'No Customer');

    $set('loading', false);
}

    



    public static function table(Table $table): Table
{
    return $table
        ->columns([
            TextColumn::make('invoice_number')
                ->label('Invoice Number')
                ->searchable()
                ->sortable(),

            TextColumn::make('appointment.appointment_id')
                ->label('Appointment ID')
                ->sortable(),

            TextColumn::make('appointment.customer.name')
                ->label('Customer Name')
                ->searchable()
                ->sortable(),

            TextColumn::make('subtotal')
                ->label('Subtotal')
                ->money('INR')
                ->sortable(),

            TextColumn::make('discount')
                ->label('Discount')
                ->money('INR')
                ->sortable(),

            TextColumn::make('tax_amount')
                ->label('Tax Amount')
                ->money('INR')
                ->sortable(),

            TextColumn::make('total_amount')
                ->label('Total Amount')
                ->money('INR')
                ->sortable(),

            TextColumn::make('payment_mode')
                ->label('Payment Mode')
                ->badge()
                ->sortable(),

            TextColumn::make('payment_date')
                ->label('Payment Date')
                ->date()
                ->sortable(),

            TextColumn::make('transaction_id')
                ->label('Transaction ID')
                ->copyable()
                ->limit(20), // Limits display length
        ])
        ->filters([
            SelectFilter::make('payment_mode')
                ->label('Payment Mode')
                ->options([
                    'cash' => 'Cash',
                    'credit_card' => 'Credit Card',
                    'upi' => 'UPI',
                    'bank_transfer' => 'Bank Transfer',
                ])
                ->multiple(),

            Filter::make('payment_date')
                ->label('Payment Date')
                ->form([
                    DatePicker::make('from')
                        ->label('From'),
                    DatePicker::make('to')
                        ->label('To'),
                ])
                ->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when($data['from'], fn ($query) => $query->whereDate('payment_date', '>=', $data['from']))
                        ->when($data['to'], fn ($query) => $query->whereDate('payment_date', '<=', $data['to']));
                }),

            // TrashedFilter::make(),
        ])
        ->actions([
            // Tables\Actions\ViewAction::make(),
            Tables\Actions\ViewAction::make()
    ->form([
        TextInput::make('invoice_number')
            ->label('Invoice Number')
            ->disabled(),

        TextInput::make('appointment.appointment_id')
            ->label('Appointment ID')
            ->disabled(),

            TextInput::make('customer_name')
            ->label('Customer Name')
            ->disabled()
            ->default(fn ($record) => $record->appointment?->customer?->name),

        TextInput::make('subtotal')
            ->label('Subtotal')
            ->prefix('₹')
            ->disabled(),

        TextInput::make('discount')
            ->label('Discount')
            ->prefix('₹')
            ->disabled(),

        TextInput::make('tax_amount')
            ->label('Tax Amount')
            ->prefix('₹')
            ->disabled(),

        TextInput::make('total_amount')
            ->label('Total Amount')
            ->prefix('₹')
            ->disabled(),

        TextInput::make('payment_mode')
            ->label('Payment Mode')
            ->disabled(),

        DatePicker::make('payment_date')
            ->label('Payment Date')
            ->disabled(),

        TextInput::make('transaction_id')
            ->label('Transaction ID')
            ->disabled(),
    ]),


            Tables\Actions\EditAction::make(),

            Tables\Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete Invoice')
                ->modalDescription('Are you sure you want to delete this invoice?'),
        ])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete Selected Invoices')
                    ->modalDescription('Are you sure you want to delete these invoices?'),
            ]),
        ]);
}


    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    public static function getEloquentQuery(): Builder
{
    return parent::getEloquentQuery()
        ->with('appointment.customer'); // Just this is enough
}
    // protected static function getEloquentQuery(): EloquentQuery
    // {
    //     return parent::getEloquentQuery()
    //         ->with([
    //             'appointment.customer', 
    //             'appointment.services',
    //         ]);
    // }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInvoices::route('/'),
            'create' => Pages\CreateInvoice::route('/create'),
            'edit' => Pages\EditInvoice::route('/{record}/edit'),
        ];
    }
    
}
