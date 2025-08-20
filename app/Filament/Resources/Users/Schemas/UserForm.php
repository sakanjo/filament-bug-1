<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\FusedGroup;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FusedGroup::make([
                    DatePicker::make('from'),
                    DatePicker::make('through'),
                    DatePicker::make('to'),
                ])
                    ->label('Timestamps')
                    ->columns([
                        'default' => 3,
                    ]),
            ]);
    }
}
