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
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make("Post")->schema([
                    TextInput::make('title')->required(),
                    TextInput::make('slug')->required(),
                    Select::make('category_id')
                        ->label('Category')
                        ->relationship('category', 'name')
                        ->required(),
                    ColorPicker::make('color')
                        ->required(),
                    MarkdownEditor::make('content')
                        ->columnSpanFull(),
                ])->columns(2)->columnSpan(2),
                Group::make()->schema([
                    Section::make("Image")->collapsible()->schema([
                        FileUpload::make('thumbnail')
                            ->image()
                            ->disk('public')
                            ->directory('thumbnails')
                            ->visibility('public'),
                    ]),
                    Section::make("Meta")->schema([
                        TagsInput::make('tags')
                                ->required(),
                        Checkbox::make('is_published')
                            ->label('Published')
                            ->default(false)
                            ->inline(),
                    ])
                ])
            ])->columns([
                'default' => 1,
                'md' => 2,
                'lg' => 3,
                'xl' => 3,
            ]);
    }
}
