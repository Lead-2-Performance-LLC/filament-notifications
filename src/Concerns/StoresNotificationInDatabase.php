<?php

namespace RalphJSmit\Filament\Notifications\Concerns;

use Illuminate\Database\Eloquent\Model;
use ReflectionClass;
use ReflectionProperty;

trait StoresNotificationInDatabase
{
    /**
     * Exclude properties of the Queueable trait.
     *
     * @var array<int,string>
     */
    protected static $excludedProperties = [
        'connection',
        'queue',
        'chainConnection',
        'chainQueue',
        'chainCatchCallbacks',
        'delay',
        'afterCommit',
        'middleware',
        'chained',
        'excludedProperties',
    ];

    public function toArray(): array
    {
        $reflection = new ReflectionClass($this);

        $data = collect($reflection->getProperties())
            ->mapWithKeys(function (ReflectionProperty $property) {
                if ($property->getDeclaringClass()->getName() !== static::class) {
                    return [];
                }

                if ($property->isStatic()) {
                    return [];
                }

                if (! $property->isInitialized($this)) {
                    return [];
                }

                if (in_array($property->getName(), static::$excludedProperties)) {
                    return [];
                }

                $value = $property->getValue($this);

                if ($value instanceof Model) {
                    $value = $value->getKey();
                }

                return [$property->getName() => $value];
            })
            ->all();

        return [
            ...$data,
            ...$this->getInternalToArray(),
        ];
    }

    protected function getInternalToArray(): array
    {
        return [
            'format' => 'filament',
            'duration' => 'persistent',
        ];
    }

    public function via(): array
    {
        return ['database'];
    }
}
