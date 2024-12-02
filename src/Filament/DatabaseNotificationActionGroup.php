<?php

namespace RalphJSmit\Filament\Notifications\Filament;

use Filament\Actions\Contracts\HasRecord;
use Filament\Support\Actions\Contracts\Groupable;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ActionGroup;

class DatabaseNotificationActionGroup extends ActionGroup
{
    public function getActions(): array
    {
        $actions = $this->getRecord()?->getFilamentNotification()->getActions() ?? [];

        return collect(array_merge($actions, $this->actions))
            ->mapWithKeys(function (Action | Groupable | \Filament\Notifications\Actions\Action $action): array {
                $action->grouped();

                if ($action instanceof HasRecord) {
                    $action->record($this->getRecord());
                }

                return [
                    $action->getName() => $action,
                ];
            })
            ->all();
    }
}
