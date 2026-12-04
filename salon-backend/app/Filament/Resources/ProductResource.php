<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use Filament\Forms;
use Filament\Tables\Columns\{TextColumn, ImageColumn, IconColumn};
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Notifications\Notification;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\{TextInput, Textarea, Select, Toggle, FileUpload, KeyValue, Grid, Repeater};

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Products';
    protected static ?string $navigationLabel = 'Add Products';

    protected static ?int $navigationSort = 9;
    public static function form(Form $form): Form
    {
        return $form->schema([
            Grid::make(2)->schema([
                Select::make('product_category_id')
                    ->label('Product Category')
                    ->relationship('productCategory', 'name')
                    ->required(),

                TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('actual_price')
                    ->label('Actual Price (₹)')
                    ->numeric()
                    ->required()
                    ->reactive(), // allow it to respond to changes

                TextInput::make('discount_percent')
                    ->numeric()
                    ->label('Discount %')
                    ->nullable()
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        $actualPrice = $get('actual_price');
                        if ($actualPrice && is_numeric($actualPrice) && is_numeric($state)) {
                            $discountedPrice = $actualPrice - ($actualPrice * ($state / 100));
                            $set('discounted_price', number_format($discountedPrice, 2, '.', ''));
                        }
                    }),

                TextInput::make('discounted_price')
                    ->label('Discounted Price (₹)')
                    ->numeric()
                    ->nullable()
                    ->dehydrated()
                    ->readOnly(),

                TextInput::make('available_quantity')
                    ->numeric()
                    ->required(),

                    Toggle::make('is_featured')
                    ->label('Featured')
                    ->default(false)
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        if ($state && Product::where('is_featured', true)->count() >= 3) {
                            // Disable the toggle if limit exceeded
                            $set('is_featured', false);
                            Notification::make()
                                ->title('You cannot add more than 3 featured products.')
                                ->danger()
                                ->send();
                        }
                    }),
            ]),

            Textarea::make('description')
                ->rows(4),

            Repeater::make('features')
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

            FileUpload::make('images')
                ->label('Product Images')
                ->multiple()
                ->image()
                ->directory('products')
                ->reorderable()
                ->preserveFilenames()
                ->maxFiles(5)
                ->columnSpanFull(),
        ]);
    }



    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),

                TextColumn::make('productCategory.name')
                    ->label('Category')
                    ->sortable(),

                TextColumn::make('actual_price')
                    ->label('Actual Price')
                    ->money('INR'),

                TextColumn::make('discounted_price')
                    ->label('Discounted Price')
                    ->money('INR'),

                TextColumn::make('available_quantity'),

                IconColumn::make('is_featured')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
