<?php

namespace App\Filament\Resources\TeamRecentWorkResource\Pages;

use App\Filament\Resources\TeamRecentWorkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTeamRecentWork extends EditRecord
{
    protected static string $resource = TeamRecentWorkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
