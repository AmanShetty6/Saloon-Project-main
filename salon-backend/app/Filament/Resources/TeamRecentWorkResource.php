<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TeamRecentWorkResource\Pages;
use App\Filament\Resources\TeamRecentWorkResource\RelationManagers;
use App\Models\TeamRecentWork;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;

class TeamRecentWorkResource extends Resource
{
    protected static ?string $model = TeamRecentWork::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Teams Management';
    protected static ?int $navigationSort = 4; // To display first in the sidebar

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('team_id')
                    ->label('Team Member')
                    ->relationship('team', 'name') // Select team member
                    ->searchable()
                    ->required(),

                TextInput::make('title')
                    ->required()
                    ->maxLength(255),

                FileUpload::make('image')
                    ->image()
                    ->directory('team_recent_works')
                    ->required(),

                Textarea::make('description')
                    ->maxLength(100) // 3-4 words
                    ->helperText('Enter 3 to 4 words only.')
                    ->required(),
            ]);

    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Work Image')
                    ->circular(),

                TextColumn::make('team.name')
                    ->label('Team Member')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('description')
                    ->limit(50), // Limit text length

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
            'index' => Pages\ListTeamRecentWorks::route('/'),
            'create' => Pages\CreateTeamRecentWork::route('/create'),
            'edit' => Pages\EditTeamRecentWork::route('/{record}/edit'),
        ];
    }
}
