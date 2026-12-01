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
                Section::make(__('Customer Profile'))
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('name')->label(__('Name')),
                        TextEntry::make('mobile')->label(__('Mobile')),
                        TextEntry::make('email')->label(__('Email'))->placeholder('-'),
                        TextEntry::make('status')->label(__('Status'))->badge(),
                        TextEntry::make('last_login_at')->label(__('Last Login'))->dateTime()->placeholder(__('Never')),
                        TextEntry::make('address')->label(__('Address'))->placeholder('-')->columnSpanFull(),
                        TextEntry::make('landmark')->label(__('Landmark'))->placeholder('-')->columnSpanFull(),
                    ]),
            ]);
    }
}
