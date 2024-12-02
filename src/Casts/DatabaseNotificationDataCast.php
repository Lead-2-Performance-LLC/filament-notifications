<?php

namespace RalphJSmit\Filament\Notifications\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use RalphJSmit\Filament\Notifications\Models\DatabaseNotification;

class DatabaseNotificationDataCast implements CastsAttributes
{
    /**
     * @param  DatabaseNotification  $model
     * @param  string  $value
     */
    public function get($model, string $key, $value, array $attributes): array
    {
        $data = json_decode($value, true);

        $filamentNotification = $model->getFilamentNotification();

        return [
            ...$data,
            'title' => $filamentNotification->getMessage(),
            'body' => $filamentNotification->getDescription(),
            'format' => 'filament',
        ];
    }

    /**
     * @param  DatabaseNotification  $model
     * @param  array  $value
     */
    public function set($model, string $key, $value, array $attributes): string
    {
        return json_encode($value);
    }
}
