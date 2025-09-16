<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('name')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('email')
                ->email()
                ->required()
                ->unique(ignoreRecord: true),

            Forms\Components\Select::make('role')
                ->options([
                    'admin' => 'Admin',
                    'staff' => 'Staff',
                ])
                ->default('staff')
                ->required(),

            Forms\Components\Toggle::make('status')
                ->label('Active')
                ->default(true),

            Forms\Components\TextInput::make('password')
                ->password()
                ->revealable()
                ->maxLength(255)
                ->dehydrateStateUsing(fn($state) => !empty($state) ? bcrypt($state) : null)
                ->required(fn($context) => $context === 'create')
                ->label('Password'),
        ]);
    }
}
