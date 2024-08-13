<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductphotoResource\Pages;
use App\Filament\Resources\ProductphotoResource\RelationManagers;
use App\Models\Productphoto;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductphotoResource extends Resource
{
    protected static ?string $model = Productphoto::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('imagepath')
                ->image()
                ->directory('images')
                ->maxSize(2048)
                ->nullable()
                ->deletable(),
                Forms\Components\Select::make('product_id') // Change TextInput to Select
                ->relationship('product', 'name') // Specify the relationship and display column
                ->required(),
               
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('imagepath')->disk('public'),
                Tables\Columns\TextColumn::make('product_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListProductphotos::route('/'),
            'create' => Pages\CreateProductphoto::route('/create'),
            'edit' => Pages\EditProductphoto::route('/{record}/edit'),
        ];
    }
}
