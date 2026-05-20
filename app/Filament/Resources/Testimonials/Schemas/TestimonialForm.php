<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                 TextInput::make('name')
                ->required(),

            TextInput::make('job'),

            FileUpload::make('photo')
                ->image()
                ->directory('testimonials')
                ->disk('public'),

            Textarea::make('message')
                ->required(),

            Toggle::make('is_active')
                ->default(true),

        ]);
            
    }
}
