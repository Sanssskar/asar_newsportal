<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make("Article Details")
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('categories')
                        ->label('Category Type')
                        ->relationship('categories','title')
                        ->preload()
                        ->multiple()
                        ->searchable()
                        ,
                        TextInput::make('title')
                            ->required(),
                        TextInput::make('slug')
                            ->required(),
                        TextInput::make('author_name')
                            ->required(),
                        RichEditor::make('description')
                            ->required()
                            ->columnSpanFull(),
                        FileUpload::make('image')
                            ->columnSpanFull()
                            ->image()
                            ->required(),
                        TextInput::make('meta_title')
                            ->columnSpanFull()

                            ->required(),
                        Textarea::make('meta_description')
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('meta_keywords')
                            ->columnSpanFull()

                            ->required(),
                    ])
            ]);
    }
}
