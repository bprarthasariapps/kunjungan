<?php

namespace App\Filament\Resources\EventResource\Pages;

use App\Filament\Resources\EventResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditEvent extends EditRecord
{
    protected static string $resource = EventResource::class;

    protected function getHeaderActions(): array
    {
        // Delete dihilangkan untuk semua role
        return [];
    }

    // Nonaktifkan tombol "Save" untuk role = register
    protected function getFormActions(): array
    {
        $user = auth()->user();

        if ($user && $user->role === 'register') {
            return []; // register tidak bisa save
        }

        return parent::getFormActions(); // admin tetap bisa save
    }
}
