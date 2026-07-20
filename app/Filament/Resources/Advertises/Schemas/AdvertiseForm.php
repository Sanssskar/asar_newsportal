<?php

namespace App\Filament\Resources\Advertises\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AdvertiseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make("Advertisement Details")
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('banner')
                            ->image()
                            ->imageEditor()
                            ->required(),
                        TextInput::make('company_name')
                            ->required(),
                        DatePicker::make('expiry_date')
                            ->required(),
                    ])
            ]);
    }
}
