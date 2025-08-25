<?php

namespace App\Filament\Resources\Comments\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CommentsRelationManager extends RelationManager
{
    protected static string $relationship = 'comments';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()->preload()
                    ->required(),
                TextInput::make('comment')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('subComment')
            ->searchable(false)
            ->paginated(false)
            ->striped()
            ->columns([
                Stack::make([
                    TextColumn::make('user.name')
                        ->label('User')
                        ->weight(FontWeight::Bold)
                        ->size(TextSize::Large)
                        ->searchable(),
                    TextColumn::make('comment')
                        ->weight(FontWeight::Light)
                        ->searchable(),
                ])
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
                //AssociateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                //CreateAction::make(),
                //DissociateAction::make(),
                DeleteAction::make(),
            ])
            ->emptyStateActions([
                CreateAction::make(),
                //AssociateAction::make(),
            ]);
    }
}
