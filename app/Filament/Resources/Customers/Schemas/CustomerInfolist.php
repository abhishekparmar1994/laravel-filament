<?php

declare(strict_types=1);

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CustomerInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Customer Profile')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('name'),
                        TextEntry::make('mobile'),
                        TextEntry::make('email')->placeholder('-'),
                        TextEntry::make('status')->badge(),
                        TextEntry::make('area.name')->label('Primary Area')->placeholder('-'),
                        TextEntry::make('last_login_at')->dateTime()->placeholder('Never'),
                        TextEntry::make('address')->placeholder('-')->columnSpanFull(),
                        TextEntry::make('landmark')->placeholder('-')->columnSpanFull(),
                    ]),
            ]);
    }
}
