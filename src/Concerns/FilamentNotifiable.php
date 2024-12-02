<?php

namespace RalphJSmit\Filament\Notifications\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Notifications\Notifiable;

trait FilamentNotifiable
{
    use Notifiable;

    public function notifications(): MorphMany
    {
        return $this
            ->morphMany(config('filament-notifications.register.models.database-notification'), 'notifiable')
            ->tap(function (Builder $query) {
                // Intercept the delete() and mark the notifications as read and done.
                $query->onDelete(function (Builder $query) {
                    $query->update([
                        'read_at' => now(),
                        'done_at' => now(),
                    ]);
                });
            })
            ->latest();
    }
}
