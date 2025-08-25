<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Enums\IconPosition;

class PostForm
{
    public static function configure(Schema $schema, bool $isRelationManager = false): Schema
    {
        return $schema
            ->components([
                Tabs::make('Create New Post')->tabs([
                    Tab::make('Post Detail')
                        ->icon('heroicon-m-inbox')->iconPosition(IconPosition::After)
                        ->schema([
                            TextInput::make('title')
                                ->required()
                                ->minLength(3)
                                ->maxLength(100)
                                ->rules(['string'])
                                ->columnSpan($isRelationManager ? 2 : 1),
                            TextInput::make('slug')
                                ->required()
                                ->minLength(3)
                                ->maxLength(100)
                                ->unique(ignoreRecord: true)
                                ->rules(['alpha_dash']),
                            ...($isRelationManager ? [] : [
                                Select::make('category_id')
                                    ->label('Category')
                                    ->relationship('category', 'name')
                                    ->required()
                                    ->rules(['exists:categories,id']),
                            ]),
                            ColorPicker::make('color')
                                ->required()
                                ->regex('/^#[0-9A-Fa-f]{6}$/'),
                        ])->columns(2),
                    Tab::make('Content')
                        ->icon('heroicon-m-document-text')->iconPosition(IconPosition::After)
                        ->schema([
                            MarkdownEditor::make('content')
                                ->columnSpanFull()
                                ->required()
                                ->minLength(10)
                                ->maxLength(5000)
                        ]),
                    Tab::make('Meta')
                        ->icon('heroicon-m-photo')->iconPosition(IconPosition::After)
                        ->schema([
                            FileUpload::make('thumbnail')
                                ->image()
                                ->disk('public')
                                ->directory('thumbnails')
                                ->visibility('public')
                                ->rules(['nullable', 'image', 'max:2048']),
                            TagsInput::make('tags')
                                ->required(),
                            Checkbox::make('is_published')
                                ->label('Published')
                                ->default(false)
                                ->inline(),
                        ])
                ])->persistTabInQueryString(),
            ])->columns(1);
    }
}
