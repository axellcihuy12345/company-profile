<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
    ->required()
    ->live(onBlur: true)
    ->afterStateUpdated(fn ($state, $set) =>
        $set('slug', \Illuminate\Support\Str::slug($state))
    ),

TextInput::make('slug')
    ->required(),

FileUpload::make('thumbnail')
    ->image()
    ->directory('posts')
      ->disk('public'),

RichEditor::make('content')
    ->required()
    ->columnSpanFull(),

Toggle::make('is_active')
    ->default(true),
            ]);
    }
}
