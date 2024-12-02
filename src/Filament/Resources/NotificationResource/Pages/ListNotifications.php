<?php

namespace RalphJSmit\Filament\Notifications\Filament\Resources\NotificationResource\Pages;

use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;
use RalphJSmit\Filament\Notifications\Filament\Resources\NotificationResource;

class ListNotifications extends ListRecords
{
    public static function getResource(): string
    {
        return config('filament-notifications.register.resources.notifications', NotificationResource::class);
    }

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
