<?php

namespace RalphJSmit\Filament\Notifications\Filament\Pages;

use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Pages\Page;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use RalphJSmit\Filament\Notifications\Filament\DatabaseNotificationActionGroup;
use RalphJSmit\Filament\Notifications\Models\DatabaseNotification;

class Notifications extends Page implements HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    protected static string $view = 'filament-notifications::filament.pages.notifications';

    public function mount(): void
    {
        //
    }

    public static function getBaseQuery(): Builder
    {
        return Filament::auth()->user()->notifications()->getQuery();
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getBaseQuery()->whereNull('read_at')->count();
    }

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-bell';
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(static::getBaseQuery())
            ->defaultSort(function (Builder $query): Builder {
                return $query->latest();
            })
            ->columns([
                IconColumn::make('icon')
                    ->label(__('filament-notifications::translations.pages.notifications.table.columns.icon.label'))
                    ->getStateUsing(fn () => true)
                    ->options(fn (DatabaseNotification $record) => [
                        $record->getFilamentNotification()->getIcon() => true,
                    ])
                    ->colors(fn (DatabaseNotification $record) => [
                        true => $record->read() ? null : $record->getFilamentNotification()->getIconColor(),
                    ]),
                TextColumn::make('message')
                    ->label(__('filament-notifications::translations.pages.notifications.table.columns.message.label'))
                    ->alignLeft()
                    ->getStateUsing(function (DatabaseNotification $record) {
                        return $record->getFilamentNotification()->getMessage();
                    })
                    ->extraHeaderAttributes(['class' => 'w-full'])
                    ->description(
                        description: function (DatabaseNotification $record) {
                            return $record->getFilamentNotification()->getDescription();
                        },
                        position: fn (DatabaseNotification $record) => $record->getFilamentNotification()->getDescriptionPosition()
                    )
                    ->wrap(),
                BadgeColumn::make('badge')
                    ->label(__('filament-notifications::translations.pages.notifications.table.columns.badge.label'))
                    ->colors(['primary'])
                    ->getStateUsing(fn (DatabaseNotification $record) => $record->unread() ? Str::upper(__('filament-notifications::translations.general.words.new')) : null),
                TextColumn::make('created_at')
                    ->label(__('filament-notifications::translations.pages.notifications.table.columns.created_at.label'))
                    ->formatStateUsing(fn (DatabaseNotification $record) => $record->created_at->diffForHumans()),
            ])
            ->actions([
                Action::make('mark_as_done')
                    ->action(fn (DatabaseNotification $record) => $record->markAsDone())
                    ->label(__('filament-notifications::translations.general.phrases.mark-as-done'))
                    ->tooltip(__('filament-notifications::translations.general.phrases.mark-as-done'))
                    ->visible(fn (DatabaseNotification $record) => $record->notDone())
                    ->icon('heroicon-o-check')
                    ->iconButton(),
                Action::make('mark_as_not_done')
                    ->action(fn (DatabaseNotification $record) => $record->markAsNotDone())
                    ->label(__('filament-notifications::translations.general.phrases.mark-as-not-done'))
                    ->tooltip(__('filament-notifications::translations.general.phrases.mark-as-not-done'))
                    ->visible(fn (DatabaseNotification $record) => $record->done())
                    ->icon('heroicon-o-x-mark')
                    ->iconButton(),
                Action::make('mark_as_bookmarked')
                    ->action(fn (DatabaseNotification $record) => $record->markAsBookmarked())
                    ->label(__('filament-notifications::translations.general.phrases.mark-as-bookmarked'))
                    ->tooltip(__('filament-notifications::translations.general.phrases.mark-as-bookmarked'))
                    ->visible(fn (DatabaseNotification $record) => $record->notBookmarked())
                    ->icon('heroicon-o-bookmark')
                    ->iconButton(),
                Action::make('mark_as_not_bookmarked')
                    ->action(fn (DatabaseNotification $record) => $record->markAsNotBookmarked())
                    ->label(__('filament-notifications::translations.general.phrases.mark-as-not-bookmarked'))
                    ->tooltip(__('filament-notifications::translations.general.phrases.mark-as-not-bookmarked'))
                    ->visible(fn (DatabaseNotification $record) => $record->bookmarked())
                    ->icon('heroicon-s-bookmark')
                    ->iconButton(),
                DatabaseNotificationActionGroup::make([
                    Action::make('mark_as_read')
                        ->label(__('filament-notifications::translations.general.phrases.mark-as-read'))
                        ->visible(fn (DatabaseNotification $record) => $record->unread())
                        ->action(fn (DatabaseNotification $record) => $record->markAsRead())
                        ->icon('heroicon-o-check-circle'),
                    Action::make('mark_as_unread')
                        ->label(__('filament-notifications::translations.general.phrases.mark-as-unread'))
                        ->visible(fn (DatabaseNotification $record) => $record->read())
                        ->action(fn (DatabaseNotification $record) => $record->markAsUnread())
                        ->icon('heroicon-o-information-circle'),
                ])
                    ->tooltip(__('filament-notifications::translations.general.words.actions')),
            ])
            ->bulkActions([
                BulkAction::make('mark_as_read')
                    ->label(__('filament-notifications::translations.general.phrases.mark-as-read'))
                    ->icon('heroicon-o-check-circle')
                    ->action(fn (Collection $records) => $records->each(fn (DatabaseNotification $notification) => $notification->markAsRead())),
                BulkAction::make('mark_as_unread')
                    ->label(__('filament-notifications::translations.general.phrases.mark-as-unread'))
                    ->icon('heroicon-o-information-circle')
                    ->color('secondary')
                    ->action(fn (Collection $records) => $records->each(fn (DatabaseNotification $notification) => $notification->markAsUnread())),
            ])
            ->filters([
                Filter::make('read')
                    ->form([
                        Select::make('read')
                            ->label(__('filament-notifications::translations.pages.notifications.table.filters.read.label'))
                            ->options([
                                'all' => __('filament-notifications::translations.general.words.all'),
                                'true' => __('filament-notifications::translations.general.words.read'),
                                'false' => __('filament-notifications::translations.general.words.not-read'),
                            ])
                            ->default('all'),
                    ])
                    ->query(fn (Builder $query, array $data) => $query
                        ->when($data['read'] === 'true')->whereNotNull('read_at')
                        ->when($data['read'] === 'false')->whereNull('read_at')),
                Filter::make('done')
                    ->form([
                        Select::make('done')
                            ->label(__('filament-notifications::translations.pages.notifications.table.filters.done.label'))
                            ->options([
                                'all' => __('filament-notifications::translations.general.words.all'),
                                'true' => __('filament-notifications::translations.general.words.done'),
                                'false' => __('filament-notifications::translations.general.words.not-done'),
                            ])
                            ->default('false'),
                    ])
                    ->query(fn (Builder $query, array $data) => $query
                        ->when($data['done'] === 'true')->whereNotNull('done_at')
                        ->when($data['done'] === 'false')->whereNull('done_at')),
                Filter::make('bookmarked')
                    ->form([
                        Select::make('bookmarked')
                            ->label(__('filament-notifications::translations.pages.notifications.table.filters.bookmarked.label'))
                            ->options([
                                'all' => __('filament-notifications::translations.general.words.all'),
                                'true' => __('filament-notifications::translations.general.words.bookmarked'),
                                'false' => __('filament-notifications::translations.general.words.not-bookmarked'),
                            ])
                            ->default('all'),
                    ])
                    ->query(fn (Builder $query, array $data) => $query
                        ->when($data['bookmarked'] === 'true')->whereNotNull('bookmarked_at')
                        ->when($data['bookmarked'] === 'false')->whereNull('bookmarked_at')),
            ])
            ->filtersLayout(FiltersLayout::Dropdown)
            ->defaultPaginationPageOption(25);
    }

    public function toggleFilter(string $name): void
    {
        $filterName = (string) Str::of($name)->after('not-')->before('-all');

        $not = Str::contains($name, 'not-');
        $all = Str::contains($name, '-all');

        $this->tableFilters[$filterName][$filterName] = $all ? null : ($not ? false : true);
    }
}
