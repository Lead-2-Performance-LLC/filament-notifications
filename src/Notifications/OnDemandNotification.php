<?php

namespace RalphJSmit\Filament\Notifications\Notifications;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notification as BaseNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;
use RalphJSmit\Filament\Notifications\Concerns\StoresNotificationInDatabase;
use RalphJSmit\Filament\Notifications\Contracts\AsFilamentNotification;
use RalphJSmit\Filament\Notifications\FilamentNotification;

class OnDemandNotification extends BaseNotification implements AsFilamentNotification
{
    use StoresNotificationInDatabase {
        getInternalToArray as protected baseGetInternalToArray;
    }

    public function __construct(
        public string $title,
        public ?string $message = null,
        public ?string $icon = null,
        public ?string $iconColor = null,
        public ?string $viewActionUrl = null,
        public ?string $viewActionLabel = null,
    ) {}

    public static function toFilamentNotification(): FilamentNotification
    {
        return FilamentNotification::make()
            ->form([
                TextInput::make('title')
                    ->label(__('filament-notifications::translations.general.words.title'))
                    ->required()
                    ->columnSpan(2),
                Textarea::make('message')
                    ->label(__('filament-notifications::translations.general.words.message'))
                    ->columnSpan(2),
                Select::make('icon')
                    ->options([
                        'heroicon-o-information-circle' => 'Information',
                        'heroicon-o-x-circle' => 'X',
                        'heroicon-o-chat-bubble-left-right' => 'Message',
                        'heroicon-o-arrow-top-right-on-square' => 'Link',
                    ])
                    ->default('heroicon-o-information-circle')
                    ->label(__('filament-notifications::translations.general.words.icon')),
                Select::make('iconColor')
                    ->options([
                        'primary' => __('filament-notifications::translations.general.words.primary'),
                        'warning' => __('filament-notifications::translations.general.words.warning'),
                        'danger' => __('filament-notifications::translations.general.words.danger'),
                    ])
                    ->default('primary')
                    ->label(__('filament-notifications::translations.general.words.icon-color')),
            ])
            ->message(fn (self $notification) => $notification->title)
            ->description(fn (self $notification) => $notification->message)
            ->icon(fn (self $notification) => $notification->icon, fn (self $notification) => $notification->iconColor)
            ->actions(function (self $notification) {
                if (! $notification->viewActionUrl) {
                    return [];
                }

                return [
                    \Filament\Notifications\Actions\Action::make('view')
                        ->label($notification->viewActionLabel ?? __('filament-notifications::translations.general.phrases.view'))
                        ->icon('heroicon-m-eye')
                        ->url($notification->viewActionUrl),
                ];
            });
    }

    public static function make(string $title): static
    {
        return new static($title);
    }

    public function title(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @deprecated Use the body()-method instead.
     */
    public function message(string $message): static
    {
        return $this->body($message);
    }

    public function body(string $body): static
    {
        $this->message = $body;

        return $this;
    }

    public function icon(string $icon): static
    {
        $this->icon = $icon;

        return $this;
    }

    public function iconColor(string $iconColor): static
    {
        $this->iconColor = $iconColor;

        return $this;
    }

    public function url(string $url, ?string $label = null): static
    {
        $this->viewActionUrl = $url;
        $this->viewActionLabel = $label;

        return $this;
    }

    public function sendToDatabase(Model | Collection | array $notifiables): static
    {
        $notifiables = Collection::wrap($notifiables);

        $constructNotificationUsing = static::toFilamentNotification()->getConstructUsing(static::class);

        $notificationInstance = $constructNotificationUsing([
            'title' => $this->title,
            'message' => $this->message,
            'icon' => $this->icon,
            'iconColor' => $this->iconColor,
            'viewActionUrl' => $this->viewActionUrl,
            'viewActionLabel' => $this->viewActionLabel,
        ]);

        Notification::send($notifiables, $notificationInstance);

        return $this;
    }

    protected function getInternalToArray(): array
    {
        return [
            ...$this->baseGetInternalToArray(),
            'actions' => [
                ...$this->viewActionUrl
                    ? [
                        \Filament\Notifications\Actions\Action::make('view')
                            ->label($this->viewActionLabel ?? __('filament-notifications::translations.general.phrases.view'))
                            ->icon('heroicon-m-eye')
                            ->url($this->viewActionUrl)
                            ->toArray(),
                    ]
                    : [],
            ],
        ];
    }
}
