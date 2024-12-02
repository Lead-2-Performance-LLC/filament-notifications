<?php

namespace RalphJSmit\Filament\Notifications\Filament\Resources\NotificationResource\Pages;

use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Notification;
use RalphJSmit\Filament\Notifications\Contracts\AsFilamentNotification;
use RalphJSmit\Filament\Notifications\Filament\Resources\NotificationResource;
use RalphJSmit\Filament\Notifications\Support\Utils;

class CreateNotification extends CreateRecord
{
    public static function getResource(): string
    {
        return config('filament-notifications.register.resources.notifications', NotificationResource::class);
    }

    protected function handleRecordCreation(array $data): Model
    {
        $notifiableClass = Utils::getMorphClassFrom($data['notifiable_type']);
        $notifiableClassOrAlias = Utils::getMorphClassOrAliasFrom($notifiableClass);

        $notifiableQuery = $notifiableClass::query();

        if (($data['notifiable_groups'] ?? null) && ($group = config("filament-notifications.notifiables.groups.{$notifiableClass}", []))) {
            // If your app is crashing here, check the `config/filament-notifications.php`
            // configuration for the correct `groups` key configuration.
            ['relationship' => $relationship, 'inverse-relationship' => $inverseRelationship, 'title-attribute' => $titleAttribute] = $group;

            $notifiableQuery->whereHas($relationship, function (Builder $query) use ($data) {
                return $query->whereKey($data['notifiable_groups']);
            });
        }

        if ($data['select_all_notifiables']) {
            $notifiables = $notifiableQuery->get();
        } else {
            $notifiables = $notifiableQuery->find($data['notifiables'] ?? []);
        }

        /** @var class-string<AsFilamentNotification> $notificationClass */
        $notificationClass = $data['notification_class'];

        $constructNotificationUsing = $notificationClass::toFilamentNotification()->getConstructUsing($notificationClass);

        $notificationInstance = $constructNotificationUsing($data['notification_constructor_data'] ?? []);

        Notification::send($notifiables, $notificationInstance);

        return config('filament-notifications.register.models.database-notification')::query()
            ->where('type', $data['notification_class'])
            ->where('notifiable_type', $notifiableClassOrAlias)
            ->unless($data['select_all_notifiables'], fn (Builder $query): Builder => $query->where('notifiable_id', (int) Arr::first($data['notifiables'])))
            ->where('created_at', '>=', now()->subSecond(10))
            ->latest()
            ->first();
    }
}
