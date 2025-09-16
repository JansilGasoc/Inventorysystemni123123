<?php

namespace App\Filament\Resources\ActivityLogs\Tables;

use Filament\Tables;
use Filament\Tables\Table;

class ActivityLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('description')
                    ->label('Action')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('causer.name')
                    ->label('Done By')
                    ->formatStateUsing(
                        fn($state, $record) =>
                        $record->causer?->name ?? $record->causer?->email ?? 'System'
                    )
                    ->sortable(),

                Tables\Columns\TextColumn::make('subject_type')
                    ->label('Target Model'),

                Tables\Columns\TextColumn::make('subject_id')
                    ->label('Target ID'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('M d, Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([])
            ->bulkActions([])
            ->filters([]);
    }
}
