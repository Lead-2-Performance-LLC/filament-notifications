<?php

namespace RalphJSmit\Filament\Notifications\Models;

use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use RalphJSmit\Filament\Notifications\Casts\DatabaseNotificationDataCast;
use RalphJSmit\Filament\Notifications\Contracts\AsFilamentNotification;
use RalphJSmit\Filament\Notifications\FilamentNotification;
use RalphJSmit\Filament\Notifications\Notifications\OnDemandNotification;

class DatabaseNotification extends \Illuminate\Notifications\DatabaseNotification
{
    protected $guarded = [];

    protected $table = 'notifications';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $primaryKey = 'id';

    protected $casts = [
        'data' => DatabaseNotificationDataCast::class,
        'read_at' => 'datetime',
        'done_at' => 'datetime',
        'bookmarked_at' => 'datetime',
    ];

    public static function booted(): void
    {
        static::addGlobalScope('where_type_database', function (Builder $query): void {
            $types = collect([OnDemandNotification::class])
                ->merge(config('filament-notifications.notifications', []))
                ->map(function (string | array $value, string | int $key) {
                    return is_numeric($key) ? $value : $key;
                });

            $query->whereIn('type', $types->all());
        });

        static::addGlobalScope('where_format_filament', function (Builder $query): void {
            // If one of the ->where's contains the ->where('data->format', 'filament') condition, then
            // we will exclude the items that are both read and done.
            $containsFilamentWhere = collect($query->getQuery()->wheres)
                ->where('column', 'data->format')
                ->where('operator', '=')
                ->where('value', 'filament')
                ->isNotEmpty();

            if (! $containsFilamentWhere) {
                return;
            }

            $query->whereNot(function (Builder $query): Builder {
                return $query->whereNotNull('read_at')->whereNotNull('done_at');
            });
        });

        static::creating(function (self $model): void {
            if ($model->type === \Filament\Notifications\DatabaseNotification::class) {
                $model->type = OnDemandNotification::class;

                $notification = Notification::fromArray($model->data);

                $model->data = [
                    ...$model->data,
                    'title' => $notification->getTitle(),
                    'message' => $notification->getBody(),
                    'icon' => $notification->getIcon(),
                    'iconColor' => $notification->getIconColor(),
                    'viewActionUrl' => ($actions = $notification->getActions())[0]->getUrl() ?? null,
                    'viewActionLabel' => $actions[1]->getLabel() ?? null,
                    'format' => 'filament',
                ];

                return;
            }

            // Set the format to the "filament"-format, so that notifications show up in the Filament UI.
            $model->data = collect($model->data)->put('format', 'filament')->toArray();
        });

        static::deleting(function (self $model): bool {
            // The Filament UI tries to delete a notification when clicking on the "X". Instead, we cancel
            // that action and mark the notification as both "read" and "done" instead.
            $model->update([
                'read_at' => now(),
                'done_at' => now(),
            ]);

            return false;
        });
    }

    public function originalData(): Attribute
    {
        return Attribute::get(function ($value, array $attributes) {
            return json_decode($attributes['data'], true);
        });
    }

    public function getNotification(?array $data = null): AsFilamentNotification
    {
        $filamentNotification = $this->getFilamentNotification();

        return ($filamentNotification->getConstructUsing($this->type))($this->originalData);
    }

    public function getFilamentNotification(): FilamentNotification
    {
        return $this->type::toFilamentNotification()->databaseNotification($this);
    }

    public function markAsDone(): void
    {
        if (is_null($this->done_at)) {
            $this->forceFill(['done_at' => $this->freshTimestamp()])->save();
        }
    }

    public function markAsNotDone(): void
    {
        if (! is_null($this->done_at)) {
            $this->forceFill(['done_at' => null])->save();
        }
    }

    public function done(): bool
    {
        return $this->done_at !== null;
    }

    public function notDone(): bool
    {
        return $this->done_at === null;
    }

    public function markAsBookmarked(): void
    {
        if (is_null($this->bookmarked_at)) {
            $this->forceFill(['bookmarked_at' => $this->freshTimestamp()])->save();
        }
    }

    public function markAsNotBookmarked(): void
    {
        if (! is_null($this->bookmarked_at)) {
            $this->forceFill(['bookmarked_at' => null])->save();
        }
    }

    public function bookmarked(): bool
    {
        return $this->bookmarked_at !== null;
    }

    public function notBookmarked(): bool
    {
        return $this->bookmarked_at === null;
    }
}
