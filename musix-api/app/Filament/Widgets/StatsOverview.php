<?php

namespace App\Filament\Widgets;

use App\Models\Artist;
use App\Models\Track;
use App\Models\TrackPlay;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Tracks', Track::count()),
            Stat::make('Total Artists', Artist::where('type', 'artist')->count()),
            Stat::make('Total Users', User::count()),
            Stat::make('Total Plays', TrackPlay::count()),
        ];
    }
}
