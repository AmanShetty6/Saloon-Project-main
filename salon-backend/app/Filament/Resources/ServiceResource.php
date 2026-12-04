<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages\CreateService;
use App\Filament\Resources\ServiceResource\Pages\EditService;
use App\Filament\Resources\ServiceResource\Pages\ListServices;
use App\Models\Service;
use FFI;
use Filament\Forms;
use Filament\Tables\Columns\IconColumn;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Illuminate\Validation\Rule;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;



    // protected static ?string $navigationIcon = 'heroicon-o-collection';
    protected static ?string $navigationIcon = 'heroicon-o-star'; 
    protected static ?string $navigationGroup = 'Services';
    protected static ?string $navigationLabel = 'Manage Services';
    protected static ?int $navigationSort = 1;

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                Section::make('Service Details')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('price')
                            ->numeric()
                            ->required()
                            ->prefix('₹') // Change as per your currency
                            ->minValue(0),

                            TextInput::make('duration')
                            ->label('Duration')
                            ->required()
                            ->prefix('🕓'), // Change as per your currency
                               

                        Textarea::make('description')
                            ->required()
                            ->columnSpanFull(),

                        Repeater::make('includes')
                            ->label('What it will include')
                            ->schema([
                                TextInput::make('point')
                                    ->label('Point')
                                    ->required(),
                            ])
                            ->addActionLabel('Add Point')
                            ->minItems(1)
                            ->collapsible()
                            ->columnSpanFull(),


                            Toggle::make('featured')
                            ->label('Featured')
                            ->default(false)
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                if ($state && Service::where('featured', true)->count() >= 3) {
                                    // Disable the toggle if limit exceeded
                                    $set('featured', false);
                                    Notification::make()
                                        ->title('You cannot add more than 3 featured Service.')
                                        ->danger()
                                        ->send();
                                }
                            }),

                        FileUpload::make('image')
                            ->image()
                            ->directory('services')
                            ->required()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Service Image')
                    ->circular(),
                
                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('price')
                    ->label('Price')
                    ->sortable(),

                TextColumn::make('duration')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable(),
                    IconColumn::make('featured')
                ->label('Featured')
                ->boolean() // Automatically displays checkmark or cross
                ->trueIcon('heroicon-o-check-circle') // Icon for "Yes"
                ->falseIcon('heroicon-o-x-circle') // Icon for "No"
                ->color(fn ($state) => $state ? 'success' : 'gray'), // Green for Yes, Gray for No
            ])
            ->filters([
                Filter::make('price_above_1000')
                    ->query(fn ($query) => $query->where('price', '>', 1000))
                    ->label('Price Above ₹1000'),
            ])
            ->searchable()
            ->defaultSort('created_at', 'desc')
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
            'index' => ListServices::route('/'),
            'create' => CreateService::route('/create'),
            'edit' => EditService::route('/{record}/edit'),
        ];
    }
}
