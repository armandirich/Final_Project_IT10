<?php

namespace App\Filament\Admin\Resources\Loans\Tables;

use App\Models\Loan;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LoansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Member')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('book.title')
                    ->label('Book')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('borrowed_at')
                    ->date()
                    ->sortable(),
                TextColumn::make('due_at')
                    ->date()
                    ->sortable(),
                TextColumn::make('returned_at')
                    ->date()
                    ->placeholder('Not returned'),
                TextColumn::make('status')
                    ->badge()
                    ->getStateUsing(fn (Loan $record): string => match (true) {
                        $record->returned_at !== null => 'Returned',
                        $record->due_at->isBefore(today()) => 'Overdue',
                        default => 'Borrowed',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'Returned' => 'success',
                        'Overdue' => 'danger',
                        default => 'warning',
                    }),
            ])
            ->filters([
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
