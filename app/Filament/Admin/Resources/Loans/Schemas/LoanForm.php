<?php

namespace App\Filament\Admin\Resources\Loans\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class LoanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship(name: 'user', titleAttribute: 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('book_id')
                    ->relationship(name: 'book', titleAttribute: 'title')
                    ->searchable()
                    ->preload()
                    ->required(),
                DatePicker::make('borrowed_at')
                    ->required()
                    ->default(now()),
                DatePicker::make('due_at')
                    ->required()
                    ->afterOrEqual('borrowed_at')
                    ->default(now()->addWeeks(2)),
                DatePicker::make('returned_at')
                    ->afterOrEqual('borrowed_at'),
            ]);
    }
}
