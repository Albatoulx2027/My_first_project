<?php

namespace App\Filament\Resources\Messages\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class MessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('اسم المرسل')
                    ->disabled(),

                TextInput::make('email')
                    ->label('البريد الإلكتروني')
                    ->disabled(),

                TextInput::make('subject')
                    ->label('عنوان الرسالة')
                    ->disabled()
                    ->columnSpanFull(),

                Textarea::make('message')
                    ->label('محتوى الرسالة')
                    ->disabled()
                    ->rows(6)
                    ->columnSpanFull(),
            ]);
    }
}
