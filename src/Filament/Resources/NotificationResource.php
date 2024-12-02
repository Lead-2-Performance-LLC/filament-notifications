<?php

namespace RalphJSmit\Filament\Notifications\Filament\Resources;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\Relationship;
use Illuminate\Support\Arr;
use Livewire\Component;
use RalphJSmit\Filament\Notifications\Contracts\AsFilamentNotification;
use RalphJSmit\Filament\Notifications\Filament\Resources\NotificationResource\Pages\CreateNotification;
use RalphJSmit\Filament\Notifications\Filament\Resources\NotificationResource\Pages\ListNotifications;
use RalphJSmit\Filament\Notifications\Filament\Resources\NotificationResource\Pages\ViewNotification;
use RalphJSmit\Filament\Notifications\Filament\Resources\NotificationResource\Widgets\EditNotificationHeader;
use RalphJSmit\Filament\Notifications\Models\DatabaseNotification;
use RalphJSmit\Filament\Notifications\Notifications\OnDemandNotification;
use RalphJSmit\Filament\Notifications\Support\Utils;

class NotificationResource extends Resource
{
    protected static ?string $navigationIcon = 'heroicon-o-bell';

    protected static ?string $label = 'Notification';

    protected static ?string $navigationLabel = 'Notifications';

    protected static ?string $navigationGroup = 'Admin';

    protected static ?string $slug = 'database-notifications';

    public static function getModel(): string
    {
        return config('filament-notifications.register.models.database-notification');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('basics')
                    ->heading(__('filament-notifications::translations.resources.notification-resource.form.schema.basics.heading'))
                    ->description(__('filament-notifications::translations.resources.notification-resource.form.schema.basics.description'))
                    ->icon('heroicon-o-cog-8-tooth')
                    ->aside()
                    ->schema([
                        Forms\Components\Select::make('notification_class')
                            ->label(__('filament-notifications::translations.resources.notification-resource.form.schema.basics.schema.notification_class.label'))
                            ->helperText(__('filament-notifications::translations.resources.notification-resource.form.schema.basics.schema.notification_class.helper_text'))
                            ->afterStateHydrated(function (?DatabaseNotification $record, Forms\Components\Select $component) {
                                if ($record) {
                                    $component->state($record->type);
                                }
                            })
                            ->options(
                                collect([OnDemandNotification::class => __('filament-notifications::translations.general.words.on-demand notification')])
                                    ->merge(config('filament-notifications.notifications'))
                                    ->mapWithKeys(function ($value, $key) {
                                        if (is_numeric($key)) {
                                            return [$value => $value];
                                        }

                                        // Assume the `$value` is an array with translated labels...
                                        if (is_array($value)) {
                                            return [$key => $value[app()->getLocale()] ?? Arr::first($value)];
                                        }

                                        return [$key => $value];
                                    })
                            )
                            ->afterStateUpdated(fn (callable $set) => $set('notification_constructor_data', []))
                            ->label(__('filament-notifications::translations.general.words.notification-class'))
                            ->required()
                            ->reactive(),
                        Forms\Components\Radio::make('notifiable_type')
                            ->label(__('filament-notifications::translations.resources.notification-resource.form.schema.basics.schema.notifiable_type.label'))
                            ->helperText(__('filament-notifications::translations.resources.notification-resource.form.schema.basics.schema.notifiable_type.helper_text'))
                            ->options(
                                $options = collect(config('filament-notifications.notifiables.classes'))
                                    ->mapWithKeys(fn ($value, $key) => is_numeric($key) ? [$value => $value] : [$key => $value])
                                    ->mapWithKeys(fn (string $value, string $key) => [Utils::getMorphClassOrAliasFrom($key) => $value])
                            )
                            ->default($options->flip()->first())
                            ->afterStateUpdated(fn (callable $set) => $set('notifiables', []))
                            ->reactive()
                            ->required(),
                        Forms\Components\Fieldset::make('recipients')
                            ->label(__('filament-notifications::translations.resources.notification-resource.form.schema.basics.schema.recipients.label'))
                            ->columns(1)
                            ->schema([
                                Forms\Components\Select::make('notifiable_groups')
                                    ->label(__('filament-notifications::translations.resources.notification-resource.form.schema.basics.schema.notifiable_group.label'))
                                    ->helperText(__('filament-notifications::translations.resources.notification-resource.form.schema.basics.schema.notifiable_group.helper_text'))
                                    ->multiple()
                                    ->hidden(function (Forms\Get $get, Component $livewire) {
                                        if ($livewire instanceof ViewNotification) {
                                            return true;
                                        }

                                        $notifiableClass = $get('notifiable_type');

                                        if (! $notifiableClass) {
                                            return true;
                                        }

                                        $notifiableClass = Utils::getMorphClassFrom($notifiableClass);

                                        $group = config("filament-notifications.notifiables.groups.{$notifiableClass}", []);

                                        return blank($group);
                                    })
                                    ->searchable()
                                    ->preload()
                                    ->getSearchResultsUsing(function (string $search, Forms\Get $get) {
                                        $notifiableClass = $get('notifiable_type');

                                        if (! $notifiableClass) {
                                            return true;
                                        }

                                        $notifiableClass = Utils::getMorphClassFrom($notifiableClass);

                                        $group = config("filament-notifications.notifiables.groups.{$notifiableClass}", []);

                                        if (! $group) {
                                            return [];
                                        }

                                        // If your app is crashing here, check the `config/filament-notifications.php`
                                        // configuration for the correct `groups` key configuration.
                                        ['relationship' => $relationship, 'inverse-relationship' => $inverseRelationship, 'title-attribute' => $titleAttribute] = $group;

                                        $notifiableClassInstance = new $notifiableClass();

                                        /** @var Relationship $relationship */
                                        $relationship = $notifiableClassInstance->{$relationship}();

                                        return $relationship->getRelated()::query()
                                            ->whereHas($inverseRelationship)
                                            ->pluck($titleAttribute, 'id');
                                    })
                                    ->getOptionLabelsUsing(function (array $values, Forms\Get $get) {
                                        $notifiableClass = $get('notifiable_type');

                                        if (! $notifiableClass) {
                                            return null;
                                        }

                                        $notifiableClass = Utils::getMorphClassFrom($notifiableClass);

                                        $group = config("filament-notifications.notifiables.groups.{$notifiableClass}", []);

                                        if (! $group) {
                                            return [];
                                        }

                                        // If your app is crashing here, check the `config/filament-notifications.php`
                                        // configuration for the correct `groups` key configuration.
                                        ['relationship' => $relationship, 'inverse-relationship' => $inverseRelationship, 'title-attribute' => $titleAttribute] = $group;

                                        $notifiableClassInstance = new $notifiableClass();

                                        /** @var Relationship $relationship */
                                        $relationship = $notifiableClassInstance->{$relationship}();

                                        return $relationship->find($values)->pluck($titleAttribute, 'id');
                                    }),
                                Forms\Components\Select::make('notifiables')
                                    ->label(__('filament-notifications::translations.resources.notification-resource.form.schema.basics.schema.notifiables.label'))
                                    ->helperText(__('filament-notifications::translations.resources.notification-resource.form.schema.basics.schema.notifiables.helper_text'))
                                    ->multiple()
                                    ->hidden(function (Forms\Get $get, Component $livewire) {
                                        if ($livewire instanceof ViewNotification) {
                                            return false;
                                        }

                                        return $get('select_all_notifiables');
                                    })
                                    ->afterStateHydrated(function (?DatabaseNotification $record, Forms\Components\Select $component) {
                                        if (! $record) {
                                            return;
                                        }

                                        $component->state([$record->notifiable_id]);
                                    })
                                    ->getSearchResultsUsing(function (string $search, Forms\Get $get) {
                                        $notifiableClass = $get('notifiable_type');

                                        if (! $notifiableClass) {
                                            return [];
                                        }

                                        $notifiableClass = Utils::getMorphClassFrom($notifiableClass);

                                        $searchAttributes = config("filament-notifications.notifiables.search-attributes.{$notifiableClass}", []);
                                        $titleAttribute = config("filament-notifications.notifiables.title-attributes.{$notifiableClass}", 'name');
                                        $group = config("filament-notifications.notifiables.groups.{$notifiableClass}");

                                        $query = $notifiableClass::query()
                                            ->limit(25);

                                        if ($group && ($notifiableGroups = $get('notifiable_groups'))) {
                                            // If your app is crashing here, check the `config/filament-notifications.php`
                                            // configuration for the correct `groups` key configuration.
                                            ['relationship' => $relationship, 'inverse-relationship' => $inverseRelationship, 'title-attribute' => $groupTitleAttribute] = $group;

                                            $query->whereHas($relationship, function (Builder $query) use ($notifiableGroups) {
                                                return $query->whereKey($notifiableGroups);
                                            });
                                        }

                                        if ($searchAttributes) {
                                            $query->where(function (Builder $query) use ($searchAttributes, $search) {
                                                foreach ($searchAttributes as $searchAttribute) {
                                                    $query->orWhere($searchAttribute, 'LIKE', "%{$search}%");
                                                }
                                            });
                                        } else {
                                            $query->where($titleAttribute, 'LIKE', "%{$search}%");
                                        }

                                        if ($searchAttributes) {
                                            return $query->get()->pluck($titleAttribute, 'id');
                                        }

                                        return $query->pluck($titleAttribute, 'id');
                                    })
                                    ->getOptionLabelsUsing(function (array $values, Forms\Get $get) {
                                        $notifiableClassOrAlias = $get('notifiable_type');

                                        if (! $notifiableClassOrAlias) {
                                            return [];
                                        }

                                        $notifiableClass = Utils::getMorphClassFrom($notifiableClassOrAlias);

                                        $titleAttribute = config(
                                            "filament-notifications.notifiables.title-attributes.{$notifiableClass}",
                                            'name'
                                        );

                                        if (blank($values)) {
                                            return [];
                                        }

                                        return $notifiableClass::find($values)->pluck($titleAttribute, 'id');
                                    })
                                    ->required()
                                    ->preload(),
                                Forms\Components\Toggle::make('select_all_notifiables')
                                    ->label(__('filament-notifications::translations.resources.notification-resource.form.schema.basics.schema.select_all_notifiables.label'))
                                    ->hidden(fn (Component $livewire) => $livewire instanceof ViewNotification)
                                    ->reactive(),
                            ])
                            ->hidden(fn (Forms\Get $get) => blank($get('notifiable_type'))),
                    ]),
                Forms\Components\Section::make('notification')
                    ->heading(__('filament-notifications::translations.resources.notification-resource.form.schema.notification.heading'))
                    ->description(__('filament-notifications::translations.resources.notification-resource.form.schema.notification.description'))
                    ->icon('heroicon-o-pencil-square')
                    ->aside()
                    ->visible(function (Forms\Get $get, Component $livewire) {
                        /** @var class-string<AsFilamentNotification> $notificationClass */
                        $notificationClass = $get('notification_class');

                        return filled($notificationClass) && $notificationClass::toFilamentNotification()
                            ->getFormSchema() && $livewire instanceof CreateNotification;
                    })
                    ->statePath('notification_constructor_data')
                    ->columns(2)
                    ->schema(function (Forms\Get $get) {
                        /** @var class-string<AsFilamentNotification> $notificationClass */
                        $notificationClass = $get('notification_class', false);

                        if (! $notificationClass) {
                            return [];
                        }

                        return $notificationClass::toFilamentNotification()->getFormSchema();
                    }),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('type')
                    ->label(__('filament-notifications::translations.general.words.notification-class'))
                    ->formatStateUsing(function (DatabaseNotification $record) {
                        $notificationClasses = collect([OnDemandNotification::class => __('filament-notifications::translations.general.words.on-demand notification')])
                            ->merge(config('filament-notifications.notifications'))
                            ->mapWithKeys(function ($value, $key) {
                                if (is_numeric($key)) {
                                    return [$value => $value];
                                }

                                // Assume the `$value` is an array with translated labels...
                                if (is_array($value)) {
                                    return [$key => $value[app()->getLocale()] ?? Arr::first($value)];
                                }

                                return [$key => $value];
                            });

                        return $notificationClasses[$record->type];
                    }),
                Tables\Columns\TextColumn::make('notifiable_type')
                    ->label(__('filament-notifications::translations.general.words.notifiable-type'))
                    ->formatStateUsing(function (DatabaseNotification $record) {
                        $notificationClasses = collect(config('filament-notifications.notifiables.classes'))->mapWithKeys(fn ($value, $key) => is_numeric($key) ? [$value => $value] : [$key => $value]);

                        return $notificationClasses[Utils::getMorphClassFrom($notificationClassOrAlias = $record->notifiable_type)];
                    }),
                Tables\Columns\TextColumn::make('notifiable_id')
                    ->label(__('filament-notifications::translations.general.words.notifiable'))
                    ->formatStateUsing(function (DatabaseNotification $record) {
                        $titleAttribute = config(
                            "filament-notifications.notifiables.title-attributes.{$record->notifiable_type}",
                            'name'
                        );

                        return $record->notifiable->{$titleAttribute};
                    }),
                Tables\Columns\TextColumn::make('read_at')
                    ->label(__('filament-notifications::translations.general.words.read_at'))
                    ->formatStateUsing(fn (DatabaseNotification $record) => $record->read_at ? $record->read_at->format('Y-m-d H:i:s') : '-')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('filament-notifications::translations.general.words.created_at'))
                    ->formatStateUsing(fn (DatabaseNotification $record) => $record->created_at?->format('Y-m-d H:i:s'))
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options(
                        collect([OnDemandNotification::class => __('filament-notifications::translations.general.words.on-demand notification')])
                            ->merge(config('filament-notifications.notifications'))
                            ->mapWithKeys(fn ($value, $key) => is_numeric($key) ? [$value => $value] : [$key => $value])
                    ),
                Tables\Filters\SelectFilter::make('notifiable_type')
                    ->options(
                        collect(config('filament-notifications.notifiables.classes'))
                            ->mapWithKeys(fn ($value, $key) => is_numeric($key) ? [$value => $value] : [$key => $value])
                            ->mapWithKeys(fn (string $value, string $key) => [Utils::getMorphClassOrAliasFrom($key) => $value])
                    ),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with('notifiable');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListNotifications::route('/'),
            'create' => CreateNotification::route('/create'),
            'view' => ViewNotification::route('/{record}'),
        ];
    }

    public static function getWidgets(): array
    {
        return [
            EditNotificationHeader::class,
        ];
    }
}
