<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AppointmentResource\Pages;
use App\Filament\Resources\AppointmentResource\RelationManagers;
use App\Models\Appointment;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\ToggleButtonsColumn;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Team;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\{Select, TextInput, DatePicker, TimePicker, Textarea, MultiSelect};
use Filament\Tables\Columns\{TextColumn, BadgeColumn};
use Filament\Tables\Actions\{EditAction, DeleteAction};
use Illuminate\Support\Str;

class AppointmentResource extends Resource
{
    protected static ?string $model = Appointment::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Bookings';
    protected static ?string $navigationLabel = 'Appointments';
    protected static ?int $navigationSort = 7;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('appointment_id')
                    ->default(fn() => 'APT-' . strtoupper(Str::random(8)))
                    ->readOnly()
                    ->required(),

                Select::make('customer_id')
                    ->label('Customer')
                    ->options(Customer::pluck('name', 'id'))
                    ->searchable()
                    ->required(),

                    Select::make('services')
                    ->label('Select Services')
                    ->relationship('services', 'title')
                    ->multiple() // ✅ This allows selecting multiple services
                    ->required(),

                Select::make('team_member_id')
                    ->label('Select Team Member')
                    ->options(Team::pluck('name', 'id'))
                    ->searchable()
                    ->required(),

                DatePicker::make('appointment_date')
                    ->label('Appointment Date')
                    ->required(),

                TimePicker::make('appointment_time')
                    ->label('Appointment Time')
                    ->required(),

                Textarea::make('special_request')
                    ->label('Special Request')
                    ->columnSpanFull()
                    ->nullable(),

                Select::make('status')
                    ->label('Appointment Status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'completed' => 'Completed',
                        'canceled' => 'Canceled',
                    ])
                    ->default('pending')
                    ->required(),
            ]);

    }

    public static function table(Table $table): Table
{
    return $table
        ->columns([
            TextColumn::make('appointment_id')
                ->label('Appointment ID')
                ->sortable()
                ->searchable(),

            TextColumn::make('customer.name')
                ->label('Customer')
                ->sortable()
                ->searchable(),

            TextColumn::make('teamMember.name')
                ->label('Team Member')
                ->sortable()
                ->searchable(),

            TextColumn::make('services.title')
                ->label('Services')
                ->limit(30),

            TextColumn::make('appointment_date')
                ->label('Date')
                ->date()
                ->sortable(),

            TextColumn::make('appointment_time')
                ->label('Time')
                ->sortable(),

                SelectColumn::make('status')
    ->label('Status')
    ->options([
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'completed' => 'Completed',
        'canceled' => 'Canceled',
    ])
    ->sortable()
    ->searchable()
    ->default('pending')
    ->rules(['required'])
    ->afterStateUpdated(fn ($record, $state) => $record->update(['status' => $state])),
        ])
        ->actions([
            EditAction::make(),
            DeleteAction::make(),
        ]);
}


    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAppointments::route('/'),
            'create' => Pages\CreateAppointment::route('/create'),
            'edit' => Pages\EditAppointment::route('/{record}/edit'),
        ];
    }
}
