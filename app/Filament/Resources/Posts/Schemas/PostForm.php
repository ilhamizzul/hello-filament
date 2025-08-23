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
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema, bool $isRelationManager = false): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make("Post")->description("Create or edit a post")->schema([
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
                    MarkdownEditor::make('content')
                        ->columnSpanFull()
                        ->required()
                        ->minLength(10)
                        ->maxLength(5000),
                ])->columns(2)->columnSpan(2),
                Group::make()->schema([
                    Section::make("Image")->collapsible()->schema([
                        FileUpload::make('thumbnail')
                            ->image()
                            ->disk('public')
                            ->directory('thumbnails')
                            ->visibility('public')
                            ->rules(['nullable', 'image', 'max:2048']), // max 2MB
                    ]),
                    Section::make("Meta")->schema([
                        TagsInput::make('tags')
                            ->required(),
                        Checkbox::make('is_published')
                            ->label('Published')
                            ->default(false)
                            ->inline(),
                    ]),
                ]),
                // Section::make("Authors")->schema([
                //     Select::make('authors')
                //         ->label('Authors')
                //         ->multiple()
                //         ->relationship('authors', 'name')
                //         ->required()
                //         ->rules(['exists:users,id']),
                // ])->columnSpanFull(),
            ])->columns([
                'default' => 1,
                'md' => 2,
                'lg' => 3,
                'xl' => 3,
            ]);
    }
}
