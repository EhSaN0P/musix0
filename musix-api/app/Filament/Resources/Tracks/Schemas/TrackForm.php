<?php

namespace App\Filament\Resources\Tracks\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

class TrackForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('artist_id')
                    ->relationship('artist', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('album_id')
                    ->relationship('album', 'name')
                    ->searchable()
                    ->nullable(),
                TextInput::make('title')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                Select::make('type')
                    ->options(['original' => 'Original', 'remix' => 'Remix'])
                    ->required(),
                FileUpload::make('cover_image')
                    ->image()
                    ->disk('public')
                    ->directory('track'),
                FileUpload::make('audio_file')
                    ->disk('public')
                    ->directory('audio')
                    ->acceptedFileTypes(['audio/mpeg', 'audio/mp4', 'audio/flac', 'audio/wav', 'audio/ogg']),
                Textarea::make('lyrics')
                    ->default(null)
                    ->columnSpanFull(),
                Select::make('genres')
                    ->relationship('genres', 'name')
                    ->multiple()
                    ->preload(),
                TextInput::make('play_count')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
