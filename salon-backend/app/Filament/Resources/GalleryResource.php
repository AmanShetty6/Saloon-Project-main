<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GalleryResource\Pages;
use App\Filament\Resources\GalleryResource\RelationManagers;
use App\Models\Gallery;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\EditAction;
use Filament\Forms\Components\Section;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;

class GalleryResource extends Resource
{
    protected static ?string $model = Gallery::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Media';
    protected static ?string $navigationLabel = 'Manage Galleries';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Gallery Details')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255),

                            Textarea::make('description')
                    ->nullable()
                    ->maxLength(100) // Keep short (3-4 words)
                    ->columnSpanFull()
                            ->helperText('Enter 3 to 4 words only.'),

                        FileUpload::make('image')
                            ->image()
                            ->directory('galleries')
                            ->required()
                            ->columnSpanFull(),

                            Toggle::make('featured')
                            ->label('Featured')
                            ->default(false)
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                if ($state && Gallery::where('featured', true)->count() >= 8) {
                                    // Disable the toggle if limit exceeded
                                    $set('featured', false);
                                    Notification::make()
                                        ->title('You cannot add more than 8 featured Gallery.')
                                        ->danger()
                                        ->send();
                                }
                            }),
                    ]),
            ]);

    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Gallery Image')
                    ->circular(),

                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('description')
                    ->limit(50)
                    ->sortable(),

                    IconColumn::make('featured')
                    ->label('Featured')
                    ->boolean() // Automatically displays checkmark or cross
                    ->trueIcon('heroicon-o-check-circle') // Icon for "Yes"
                    ->falseIcon('heroicon-o-x-circle') // Icon for "No"
                    ->color(fn ($state) => $state ? 'success' : 'gray'), // Green for Yes, Gray for No

                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListGalleries::route('/'),
            'create' => Pages\CreateGallery::route('/create'),
            'edit' => Pages\EditGallery::route('/{record}/edit'),
        ];
    }
}
