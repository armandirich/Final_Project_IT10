<?php

namespace App\Filament\Admin\Resources\Authors\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AuthorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('nationality')
                    ->required()
                    ->maxLength(100),
                TextInput::make('birth_year')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue((int) now()->format('Y')),
                Toggle::make('is_featured')
                    ->label('Featured author'),
                Textarea::make('biography')
                    ->rows(4)
                    ->columnSpanFull(),
            ]);
    }
}
