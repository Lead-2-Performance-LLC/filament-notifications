<?php

namespace RalphJSmit\Filament\Notifications;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Traits\Conditionable;
use RalphJSmit\Filament\Notifications\Contracts\AsFilamentNotification;
use RalphJSmit\Filament\Notifications\Models\DatabaseNotification;
use ReflectionClass;
use ReflectionParameter;
use ReflectionProperty;

class FilamentNotification
{
    use Conditionable;

    protected array | Closure $actions = [];

    protected ?Closure $constructUsing = null;

    protected DatabaseNotification $databaseNotification;

    protected string | Closure | HtmlString | null $description = null;

    protected string $descriptionPosition = 'below';

    protected array $formSchema = [];

    protected null | string | Closure $icon = 'heroicon-o-bell';

    protected null | string | Closure $iconColor = 'primary';

    protected string | Closure | null $message = null;

    public static function make(): static
    {
        return new static();
    }

    public function actions(array | Closure $actions = []): static
    {
        $this->actions = $actions;

        return $this;
    }

    public function constructUsing(Closure $callback): static
    {
        $this->constructUsing = $callback;

        return $this;
    }

    public function databaseNotification(DatabaseNotification $notification): static
    {
        $this->databaseNotification = $notification;

        return $this;
    }

    public function description(string | Closure | HtmlString | null $callback, string $descriptionPosition = 'below'): static
    {
        [$this->description, $this->descriptionPosition] = [$callback, $descriptionPosition];

        return $this;
    }

    protected function evaluate($value, array $parameters = []): mixed
    {
        if ($value instanceof Closure) {
            return app()->call(
                $value,
                array_merge(['notification' => $this->getNotification()], $parameters)
            );
        }

        return $value;
    }

    public function form(array $schema = []): static
    {
        $this->formSchema = $schema;

        return $this;
    }

    public function getActions(): array
    {
        return $this->evaluate($this->actions);
    }

    public function getConstructUsing($notificationClass): ?Closure
    {
        return $this->constructUsing ?? function (array $data) use ($notificationClass) {
            $reflection = new ReflectionClass($notificationClass);

            $constructorParameters = collect($reflection->getConstructor()->getParameters())
                ->mapWithKeys(function (ReflectionParameter $parameter) use ($data) {
                    if (! array_key_exists($parameter->getName(), $data)) {
                        return [];
                    }

                    $value = $data[$parameter->getName()];

                    if ($parameter->hasType() && is_subclass_of($type = $parameter->getType()->getName(), Model::class)) {
                        $value = $type::find($value);
                    }

                    return [$parameter->getName() => $value];
                })
                ->all();

            $properties = collect($reflection->getProperties())
                ->mapWithKeys(function (ReflectionProperty $property) use ($data, $notificationClass) {
                    if (! array_key_exists($property->getName(), $data)) {
                        return [];
                    }

                    if ($property->class !== $notificationClass) {
                        return [];
                    }

                    if ($property->isPromoted()) {
                        return [];
                    }

                    $value = $data[$property->getName()] ?? null;

                    return [$property->getName() => $value];
                })
                ->all();

            $notification = new $notificationClass(...$constructorParameters);

            foreach ($properties as $property => $value) {
                invade($notification)->{$property} = $value;
            }

            return $notification;
        };
    }

    public function getDatabaseNotification(): DatabaseNotification
    {
        return $this->databaseNotification;
    }

    public function getDescription(): string | HtmlString | null
    {
        return $this->evaluate($this->description);
    }

    public function getDescriptionPosition(): string
    {
        return $this->evaluate($this->descriptionPosition) ?? 'below';
    }

    public function getFormSchema(): array
    {
        return $this->formSchema;
    }

    public function getIcon(): ?string
    {
        return $this->evaluate($this->icon) ?? 'heroicon-o-information-circle';
    }

    public function getIconColor(): ?string
    {
        return $this->evaluate($this->iconColor) ?? 'primary';
    }

    public function getMessage(): ?string
    {
        return $this->evaluate($this->message);
    }

    public function getNotification(): AsFilamentNotification
    {
        return $this->getDatabaseNotification()->getNotification();
    }

    public function icon(null | string | Closure $callback, string | Closure $color): static
    {
        $this->icon = $callback;
        $this->iconColor = $color;

        return $this;
    }

    public function message(string | Closure $callback): static
    {
        $this->message = $callback;

        return $this;
    }
}
