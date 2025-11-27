<?php

namespace App\Filament\Resources\EventResource\Pages;

use App\Filament\Resources\EventResource;
use Filament\Resources\Pages\Page;

class ViewPermohonans extends Page
{
    protected static string $resource = EventResource::class;
    protected static array $relationManagers = [];


    protected static string $view = 'filament.resources.event-resource.pages.view-kunjungan';

    public function getRelationManagers(): array
    {
        return [
            EventResource\RelationManagers\PermohonansRelationManager::class,
        ];
    }
}
