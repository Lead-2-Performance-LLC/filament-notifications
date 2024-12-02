<?php

namespace RalphJSmit\Filament\Notifications\Contracts;

use RalphJSmit\Filament\Notifications\FilamentNotification;

interface AsFilamentNotification
{
    public static function toFilamentNotification(): FilamentNotification;
}
