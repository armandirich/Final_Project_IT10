<?php

namespace App\Filament\Admin\Resources\Books\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                Select::make('author_id')
                    ->relationship(name: 'author', titleAttribute: 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('category')
                    ->options([
                        'Fiction' => 'Fiction',
                        'Science Fiction' => 'Science Fiction',
                        'Historical Fiction' => 'Historical Fiction',
                        'Literary Fiction' => 'Literary Fiction',
                        'Nonfiction' => 'Nonfiction',
                    ])
                    ->required(),
                TextInput::make('isbn')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(20),
                TextInput::make('published_year')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue((int) now()->format('Y')),
                TextInput::make('available_copies')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->default(1),
                Textarea::make('description')
                    ->rows(4)
                    ->columnSpanFull(),
            ]);
    }
}
