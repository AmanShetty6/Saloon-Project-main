<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TeamResource\Pages;
use App\Filament\Resources\TeamResource\RelationManagers;
use App\Models\Team;
use Filament\Forms;
use Filament\Forms\Components\Repeater;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Forms\Components\FileUpload;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;

class TeamResource extends Resource
{
    protected static ?string $model = Team::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Teams Management';
    protected static ?int $navigationSort = 3; // To display first in the sidebar

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('category')
                    ->label('Stylist Category')
                    ->placeholder('Enter category name')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),

                Textarea::make('description')
                    ->required()
                    ->maxLength(100) // Keep short (3-4 words)
                    ->columnSpanFull()
                    ->helperText('Enter 3 to 4 words only.'),

                Repeater::make('expertise')
                    ->label('Expertise')
                    ->schema([
                        TextInput::make('point')
                            ->label('Point')
                            ->required(),
                    ])
                    ->addActionLabel('Add Expertise')
                    ->minItems(1)
                    ->collapsible()
                    ->columnSpanFull(),

                    Toggle::make('featured')
                    ->label('Featured')
                    ->default(false)
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        if ($state && Team::where('featured', true)->count() >= 4) {
                            // Disable the toggle if limit exceeded
                            $set('featured', false);
                            Notification::make()
                                ->title('You cannot add more than 4 featured Team.')
                                ->danger()
                                ->send();
                        }
                    }),

                TextInput::make('instagram')
                    ->label('Instagram Link')
                    ->url()
                    ->nullable(),

                TextInput::make('facebook')
                    ->label('Facebook Link')
                    ->url()
                    ->nullable(),

                TextInput::make('linkedin')
                    ->label('LinkedIn Link')
                    ->url()
                    ->nullable(),

                FileUpload::make('image')
                    ->image()
                    ->directory('teams')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            ImageColumn::make('image')
                ->label('Profile Image')
                ->circular(),

            TextColumn::make('name')
                ->searchable()
                ->sortable(),

                TextColumn::make('category')
                ->label('Stylist Category')
                ->sortable()
                ->color('blue') // Set the same color for all categories
                ->formatStateUsing(fn ($state) => ucfirst($state)), // Capitalize first letter

                IconColumn::make('featured')
                ->label('Featured')
                ->boolean() // Automatically displays checkmark or cross
                ->trueIcon('heroicon-o-check-circle') // Icon for "Yes"
                ->falseIcon('heroicon-o-x-circle') // Icon for "No"
                ->color(fn ($state) => $state ? 'success' : 'gray'), // Green for Yes, Gray for No

            TextColumn::make('description')
                ->label('Short Description')
                ->limit(50),

            TextColumn::make('created_at')
                ->label('Created At')
                ->dateTime()
                ->sortable(),
        ])
        ->filters([])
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
            'index' => Pages\ListTeams::route('/'),
            'create' => Pages\CreateTeam::route('/create'),
            'edit' => Pages\EditTeam::route('/{record}/edit'),
        ];
    }
}
