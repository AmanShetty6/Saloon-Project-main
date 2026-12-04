<?php

namespace App\Filament\Resources\TeamRecentWorkResource\Pages;

use App\Filament\Resources\TeamRecentWorkResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTeamRecentWorks extends ListRecords
{
    protected static string $resource = TeamRecentWorkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
