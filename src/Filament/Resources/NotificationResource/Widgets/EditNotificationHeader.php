<?php

namespace RalphJSmit\Filament\Notifications\Filament\Resources\NotificationResource\Widgets;

use Filament\Widgets\Widget;

class EditNotificationHeader extends Widget
{
    protected int | string | array $columnSpan = 'full';

    protected static string $view = 'filament-notifications::filament.resources.notification-resource.widgets.edit-notification-header';
}
