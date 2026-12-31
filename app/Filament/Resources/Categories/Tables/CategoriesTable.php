<?php

namespace App\Filament\Resources\Categories\Tables;

use App\Models\Category;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nome')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('description')
                    ->label('Descrição')
                    ->limit(60)
                    ->placeholder('Sem descrição'),
                TextColumn::make('products_count')
                    ->label('Produtos')
                    ->counts('products'),
                TextColumn::make('created_at')
                    ->label('Criada em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Editar'),
                DeleteAction::make()
                    ->label('Excluir')
                    ->disabled(fn (Category $record): bool => $record->products_count > 0)
                    ->tooltip(fn (Category $record): ?string => $record->products_count > 0
                        ? 'Remova os produtos vinculados antes de excluir esta categoria.'
                        : null),
            ]);
    }
}
