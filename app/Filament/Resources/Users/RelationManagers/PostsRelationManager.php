<?php

namespace App\Filament\Resources\Users\RelationManagers;

use App\Filament\Resources\Posts\Schemas\PostForm;
use Filament\Actions\AttachAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DetachAction;
use Filament\Actions\DetachBulkAction;
use Filament\Actions\EditAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PostsRelationManager extends RelationManager
{
    protected static string $relationship = 'posts';

    public function form(Schema $schema): Schema
    {
        return PostForm::configure($schema, true);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('title')->limit(40)->searchable(),
                IconColumn::make('is_published')->boolean()->sortable(),
                ImageColumn::make('thumbnail')
                    ->disk('public') // if using the 'public' disk
                    ->url(fn ($record) => asset('storage/' . $record->thumbnail))
                    ->toggleable(isToggledHiddenByDefault: false)
                    ->imageHeight(150)
                    ->imageWidth('auto')
                    ->openUrlInNewTab(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
                //AttachAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                //DetachAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //DetachBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
