<?php

namespace RalphJSmit\Filament\Notifications;

use Filament\Contracts\Plugin;
use Filament\Navigation\UserMenuItem;
use Filament\Notifications\Notification;
use Filament\Panel;
use RalphJSmit\Filament\Notifications\Filament\Pages\Notifications;

class FilamentNotifications implements Plugin
{
    public static function make(): static
    {
        $plugin = app(static::class);

        $plugin->setUp();

        return $plugin;
    }

    public static function get(): static
    {
        return filament(app(static::class)->getId());
    }

    public function getId(): string
    {
        return 'ralphjsmit/laravel-filament-notifications';
    }

    public function register(Panel $panel): void
    {
        $panel
            ->pages(config('filament-notifications.register.pages', []))
            ->resources(config('filament-notifications.register.resources', []));
    }

    public function boot(Panel $panel): void
    {
        $panel->userMenuItems($this->getUserMenuItems($panel));
    }

    protected function setUp(): void
    {
        //
    }

    protected function getUserMenuItems(Panel $panel): array
    {
        $userMenuItems = [];

        $notificationsPageRegistered = false;

        foreach ($panel->getPages() as $registeredPage) {
            if (is_subclass_of($registeredPage, Notification::class)) {
                $notificationsPageRegistered = true;
            }
        }

        if ($notificationsPageRegistered) {
            $userMenuItems[] = UserMenuItem::make()
                ->label(__('filament-notifications::translations.pages.notifications.title'))
                ->url(fn () => Notifications::getUrl())
                ->icon('heroicon-o-bell');
        }

        return $userMenuItems;
    }
}
