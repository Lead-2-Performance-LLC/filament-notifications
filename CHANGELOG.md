# Changelog

All notable changes to `ralphjsmit/laravel-filament-notifications` will be documented in this file.

## 2.5.0 - 2024-08-30

- Feat: ability to translate notification class labels.

## 2.4.2 - 2024-07-20

- Fix: do not crash when no notifiable groups are defined

## 2.4.1 - 2024-06-15

- Fix: translation typo.

## 2.4.0 - 2024-06-15

- Feat: refactor admin resource

## 2.3.0 - 2024-06-08

- Feat: support native Filament database notifications

## 2.2.4 - 2024-04-24

- Feat: add ability to add URL to OnDemandNotification.

## 2.2.1 - 2024-03-22

- Fix: use Filament set auth guard instead of default auth guard.

## 2.2.0 - 2024-03-19

- Laravel 11.x Compatibility.

## 2.1.5 - 2024-01-25

- Fix notification classname not showing up in admin.

## 2.1.4 - 2024-01-20

- Fix: some icons in on demand notification.

## 2.1.3 - 2024-01-20

- Fix: notification hiding after a few seconds.
- Fix: error when adding custom Notification actions.
- Fix: no message showing up in table

## 1.4.3 - 2023-12-30

- Support new authentication flow.

## 2.1.2 - 2023-12-30

- Support new authentication flow.

## 2.1.1 - 2023-12-07

- Allow support of `spatie/invade` version ^2.0.

## 2.1.0 - 2023-10-09

- Fix error registering notifications page different then resource.
- Fix notifications page with V3 support.

## 2.0.1 - 2023-09-12

- Fixes a bug that could cause an error in some cases when constructing the navigation badge.

## 2.0.0 - 2023-08-07

- Add Filament V3 support.

## 1.4.2 - 2023-05-08

- Fix for database notification types not parsed from config correctly

## 1.4.0 - 2023-02-17

- Add Laravel 10 support in #4

## 1.3.3 - 2023-01-09

- Fix "route not found" error when Notifications page wasn't registered in config.

## 1.3.2 - 2022-12-23

- Add support for closures + Filament notifications modal.
- Add support for evaluation actions using a closure.

## 1.3.1 - 2022-12-23

- Fix lazyloading issue on notifications admin index page

## 1.3.0 - 2022-12-08

- Add support for sending on demand notifications via code.

## 1.2.2 - 2022-12-06

- Update configuration file to reduce potential confusion.

## 1.2.1 - 2022-12-06

- General fixes.

## 1.2.0 - 2022-12-06

- Ensure long notification messages show up properly.
- Add support for notifiables with morph map.
- Add support for the default Laravel notifications modal.

## 1.1.3 - 2022-12-01

- Fix issue with trying to edit notification (EditAction instead of ViewAction).

## 1.1.2 - 2022-11-28

- Fix typo in icon class name.

## 1.1.1 - 2022-09-27

– Remove "select all" button on ViewNotification page.

## 1.1.0 - 2022-09-27

– Support selecting all notifiables at once.

## 1.0.9 - 2022-09-07

– Fix Filament notifications table name #2.

## 1.0.8 - 2022-09-05

– Fix Filament notifications table name.

## 1.0.7 - 2022-09-02

– Move title attribute filtering to database for increased performance.
– Fix sending OnDemandNotification without icon and/or icon color.

## 1.0.6 - 2022-09-01

– Use cursor to prevent timeouts when using large datasets.

## 1.0.5 - 2022-09-01

– Fix breaking change introduced by Filament https://github.com/filamentphp/filament/pull/3768.

## 1.0.3 - 2022-08-24

– Fix: when overriding admin resource, individual pages are still referring to the original resource class and not the extended resource class.

## 1.0.2 - 2022-08-24

– Update icon of notifications page.

## 1.0.1 - 2022-08-11

– Remove incorrect license file.

## 1.0.0 - 2022-08-10

– Initial release!
