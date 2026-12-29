<div class="filament-hidden">

![Filament Help Desk](https://raw.githubusercontent.com/jeffersongoncalves/filament-help-desk/3.x/art/jeffersongoncalves-filament-help-desk.png)

</div>

# Filament Help Desk

[![Buy Me A Coffee](https://img.shields.io/badge/Buy%20Me%20A%20Coffee-support-FFDD00?style=flat-square&logo=buy-me-a-coffee&logoColor=black)](https://buymeacoffee.com/jeffersongoncalves)

[![Latest Version on Packagist](https://img.shields.io/packagist/v/jeffersongoncalves/filament-help-desk.svg?style=flat-square)](https://packagist.org/packages/jeffersongoncalves/filament-help-desk)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/jeffersongoncalves/filament-help-desk/tests.yml?branch=3.x&label=tests&style=flat-square)](https://github.com/jeffersongoncalves/filament-help-desk/actions?query=workflow%3Atests+branch%3A3.x)
[![Total Downloads](https://img.shields.io/packagist/dt/jeffersongoncalves/filament-help-desk.svg?style=flat-square)](https://packagist.org/packages/jeffersongoncalves/filament-help-desk)
[![License](https://img.shields.io/packagist/l/jeffersongoncalves/filament-help-desk.svg?style=flat-square)](LICENSE.md)

Filament plugins for [jeffersongoncalves/laravel-help-desk](https://github.com/jeffersongoncalves/laravel-help-desk) — providing User, Operator, and Admin panels for ticket management.

## Version Compatibility

| `filament-help-desk` | `laravel-help-desk` | Filament |
| --- | --- | --- |
| [`1.x`](https://github.com/jeffersongoncalves/filament-help-desk/tree/1.x) | `^1.13` | `v3` |
| [`2.x`](https://github.com/jeffersongoncalves/filament-help-desk/tree/2.x) | `^1.13` | `v4` |
| [`3.x`](https://github.com/jeffersongoncalves/filament-help-desk/tree/3.x) | `^1.13` | `v5` |

## Installation

You can install the package via composer:

```bash
composer require jeffersongoncalves/filament-help-desk:^3.0
```

### Publish config (optional)

```bash
php artisan vendor:publish --tag="filament-help-desk-config"
```

### Publish views (optional)

```bash
php artisan vendor:publish --tag="filament-help-desk-views"
```

> **Upgrading with published views:** the admin and operator panels now download attachments through the ticket page. Views you published before that keep their direct links to the storage disk, which a private disk refuses with a 403. Before you rely on a private disk, merge the changes in these views into your copies under `resources/views/vendor/filament-help-desk`: `admin/pages/view-ticket.blade.php`, `operator/pages/view-ticket.blade.php` and `ticket/comment.blade.php`. They include the new partial `ticket/attachment.blade.php`; without a copy of your own, the one in the package is used.

### Publish translations (optional)

```bash
php artisan vendor:publish --tag="filament-help-desk-translations"
```

> **Note:** Make sure you have already installed and configured [jeffersongoncalves/laravel-help-desk](https://github.com/jeffersongoncalves/laravel-help-desk) (migrations, config, etc.) before using this package. On a satellite application running `HELPDESK_DRIVER=api` there are no migrations to run at all — see [Satellite applications](#satellite-applications-helpdesk_driverapi).

## Setup

### 1. Add traits to your User model

```php
use JeffersonGoncalves\HelpDesk\Concerns\HasTickets;
use JeffersonGoncalves\HelpDesk\Concerns\IsOperator;

class User extends Authenticatable
{
    use HasTickets;
    use IsOperator; // Only needed for users who act as operators/admins
}
```

### 2. Register plugins in your Filament panels

This package provides **3 independent plugins** that can be registered in any combination across your panels — except on a satellite, where only the User plugin may be registered and the other two throw at boot.

#### User Plugin

For end-users to create and track their tickets.

```php
use JeffersonGoncalves\FilamentHelpDesk\FilamentHelpDeskUserPlugin;

class UserPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            // ...
            ->plugins([
                FilamentHelpDeskUserPlugin::make(),
            ]);
    }
}
```

**Provides:**
- Ticket creation form (department, category, priority, attachments)
- Ticket listing with status/priority filters
- Ticket detail view with comment timeline and reply form
- Stats widget: open, pending, resolved, total tickets

#### Operator Plugin

For support agents to manage and respond to tickets.

```php
use JeffersonGoncalves\FilamentHelpDesk\FilamentHelpDeskOperatorPlugin;

class OperatorPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            // ...
            ->plugins([
                FilamentHelpDeskOperatorPlugin::make(),
            ]);
    }
}
```

**Provides:**
- Tabbed ticket queue (My Tickets, Unassigned, All)
- Ticket management: change status, priority, assign operators
- Internal notes and canned responses
- Tickets by status chart widget
- Assigned tickets table widget

##### Optional: Kanban board

A drag-and-drop alternative to the ticket table, backed by [`jeffersongoncalves/filament-kanban`](https://github.com/jeffersongoncalves/filament-kanban). It's a `suggest`, not a hard dependency — the table stays the default view either way, and calling `->kanban()` without the package installed is a no-op rather than an error.

```bash
composer require jeffersongoncalves/filament-kanban
```

```php
FilamentHelpDeskOperatorPlugin::make()->kanban(),
```

Columns are `Open`, `Pending`, `In Progress`, `On Hold` and `Resolved` — `Closed` is left off, since a Kanban is a working queue. Dragging a card calls `TicketService::changeStatus()`, so it respects `TicketStatus::allowedTransitions()` the same way the table's status actions do; an illegal move snaps back with no server-side change. There's no `order_column` on `help_desk_tickets`, so cards within a column are read in `created_at` order and reordering within a column is visual only — it doesn't persist across a reload.

#### Admin Plugin

For administrators to configure the help desk system.

```php
use JeffersonGoncalves\FilamentHelpDesk\FilamentHelpDeskAdminPlugin;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            // ...
            ->plugins([
                FilamentHelpDeskAdminPlugin::make(),
            ]);
    }
}
```

**Provides:**
- Department CRUD with operator management
- Category CRUD with hierarchical support
- Canned response CRUD
- Email channel configuration
- Full ticket management (all tickets, all statuses)
- Restoring deleted tickets, from the ticket list with the deleted records filter
- Stats overview and priority distribution widgets

> **Tip:** You can combine plugins in a single panel. For example, register both `FilamentHelpDeskAdminPlugin` and `FilamentHelpDeskOperatorPlugin` in your admin panel.

Notification emails link to the ticket's view page: the requester lands on the User panel, everyone else on the Operator panel (or the Admin panel when there is no Operator panel). To send them elsewhere, register your own `Ticket::resolveNotificationUrlUsing(...)` in your `AppServiceProvider` — it overrides the plugin's.

### 3. Register a morph alias when sharing one Help Desk database

Tickets store the requester and the assigned operator as polymorphic pairs (`user_type`/`user_id`, `assigned_to_type`/`assigned_to_id`). The plugin resolves the type side through `getMorphClass()`, so it honours any morph map you enforce.

If several applications point at the **same** Help Desk database (see the configurable database connection in [`jeffersongoncalves/laravel-help-desk`](https://github.com/jeffersongoncalves/laravel-help-desk)), you **must** give each application its own morph alias. Every Laravel app calls its model `App\Models\User`, so without an alias user `#5` of app A and user `#5` of app B collapse into the same `(user_type, user_id)` pair and each one sees the other's tickets.

```php
// AppServiceProvider::boot() of each application
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\Relation;

Relation::enforceMorphMap([
    'app-a-user' => User::class,
]);
```

Single-application installs need no change: with no morph map registered, `getMorphClass()` returns the class name, which is what is already stored.

### 4. What the panels show across applications

Two more things follow from a shared database, and both work on their own once `jeffersongoncalves/laravel-help-desk` is at `^1.5`.

**People from applications you do not have installed.** The central application cannot load a requester or comment author whose model lives elsewhere — touching that relation raises `Class "..." not found`. The core package copies each person's name and email onto the row as it is written, and the panels read `requester_name` and `author_name`, which return the live model where it resolves and the copy where it does not.

The panels write that copy too, including for attachment uploaders, which the core package only does for attachments created through its own `AttachmentService`. Nothing displays the uploader today, but `$attachment->uploader_name` is there for anything that does. Rows written before `laravel-help-desk` 1.4 — 1.5 for uploaders — have no copy and read as blank.

**Which application a ticket came from.** Give each application a key and a label:

```dotenv
# .env of each application
HELPDESK_APP_KEY=app-a
HELPDESK_APP_NAME="Application A"
```

Tickets are stamped with the key on creation, and the label travels with the ticket, since the central application has no configuration describing the others. The Admin and Operator ticket tables then show an **Application** column and a filter, and the ticket detail view names the originating application. Where no ticket carries a key, none of that appears — a single-application install sees no change. The User panel never shows it: every ticket a requester sees comes from the application they are already in.

### 5. Satellite applications with one central panel

The three plugins are independent, which is what lets a whole support desk be split across applications: each satellite application exposes only the end-user side, and one central application runs the queue and the administration.

| | Satellite application | Central application |
| --- | --- | --- |
| Plugins | `FilamentHelpDeskUserPlugin` | `FilamentHelpDeskOperatorPlugin`, `FilamentHelpDeskAdminPlugin` |
| Help desk migrations | never runs them | owns the schema, runs them |
| `HELPDESK_APP_KEY` | its own key | unset |
| `HELPDESK_SCOPE_TO_APP` | `true` | `false` |

```dotenv
# Satellite application
HELPDESK_DB_CONNECTION=help_desk
HELPDESK_APP_KEY=app-a
HELPDESK_APP_NAME="Application A"
HELPDESK_SCOPE_TO_APP=true
```

```dotenv
# Central application — sees every application's tickets
HELPDESK_DB_CONNECTION=help_desk
```

Four things decide whether this works.

**Only the central application migrates.** Laravel records applied migrations in each application's *own* default connection, so a satellite that publishes and runs the help desk migrations tries to create tables that already exist. Satellites install `jeffersongoncalves/laravel-help-desk`, point `HELPDESK_DB_CONNECTION` at the shared connection, and stop there.

**Every application needs its own morph alias** — section 3 above. Without it the requester keys collide and each application's users read the other's tickets.

**Attachments need a shared disk.** `help-desk.ticket.attachment_disk` defaults to `local`, which leaves each upload on the disk of whichever application received it, so the central panel cannot serve a file a satellite stored. Point every application at the same S3-style disk. It can be a private one: the admin and operator panels hand out the files from the ticket page, to whoever may view the ticket. If you published the views earlier, update them first: see [Publish views](#publish-views-optional).

**`HELPDESK_SCOPE_TO_APP` belongs on the satellites only.** It scopes *every* `Ticket` query to that application's key, which is what keeps a satellite's User panel honest even before the morph alias is considered. Leave it off centrally, or the Admin and Operator panels see nothing.

See [Sharing One Help Desk Database Across Applications](https://github.com/jeffersongoncalves/laravel-help-desk#sharing-one-help-desk-database-across-applications) in the core package for the data side of the same topology.

### 6. Multi-company portals

One installation can serve several client companies from the same User panel, where everyone at a company sees every ticket their company raised — not just the ones they opened themselves. It needs `jeffersongoncalves/laravel-help-desk` `^1.13` — 1.12 added the nullable `company_id` column to `help_desk_tickets`, so publish and run its migrations after upgrading.

Then give your User model a `company_id`, and optionally a `company_name` to show in the Admin and Operator panels. The package has no notion of what a "company" is, so any string or integer works — columns on `users`, or accessors when the company lives elsewhere:

```php
class User extends Authenticatable
{
    use HasTickets;

    // Only needed when `users` has no `company_id` column of its own
    public function getCompanyIdAttribute(): ?string
    {
        return $this->company?->id;
    }

    // Optional: the label the Admin and Operator panels show
    public function getCompanyNameAttribute(): ?string
    {
        return $this->company?->name;
    }
}
```

With that in place:

- **User panel** — a user with a `company_id` sees, opens and comments on every ticket of their company; a ticket from another company returns a 404. A user whose `company_id` is `null` keeps the default behaviour and sees only their own tickets.
- **New tickets** — the requester's `company_id` is copied onto the ticket on creation, and so is `company_name`, the way the requester's own name is — so a later rename does not rewrite old tickets.
- **Admin and Operator panels** — the ticket table gains a **Company** column and filter, and the ticket detail view shows the company, all labelled with `company_name`. Tickets created without a name (before `laravel-help-desk` 1.13, or for a user with no `company_name`) show the `company_id` instead. Where no ticket carries a company, none of that appears, so a single-company install sees no change.

Each user belongs to one company at a time — there is no switcher for a user who works for several. Company scoping applies to the database driver; a satellite running `HELPDESK_DRIVER=api` lists the requester's own tickets.

## Configuration

The configuration file `config/filament-help-desk.php` allows you to customize:

```php
return [
    'user' => [
        'resource' => \JeffersonGoncalves\FilamentHelpDesk\User\Resources\TicketResource::class,
        'widgets' => [
            \JeffersonGoncalves\FilamentHelpDesk\User\Widgets\UserTicketStatsWidget::class,
        ],
        'navigation_group' => 'Support',
        'navigation_icon' => 'heroicon-o-ticket',
        'navigation_sort' => null,
        'slug' => 'tickets',
    ],
    'operator' => [
        'resource' => \JeffersonGoncalves\FilamentHelpDesk\Operator\Resources\TicketResource::class,
        'widgets' => [
            \JeffersonGoncalves\FilamentHelpDesk\Operator\Widgets\TicketsByStatusWidget::class,
            \JeffersonGoncalves\FilamentHelpDesk\Operator\Widgets\AssignedTicketsWidget::class,
        ],
        'navigation_group' => 'Help Desk',
        'navigation_icon' => 'heroicon-o-inbox-stack',
        'slug' => 'tickets',
    ],
    'admin' => [
        'navigation_group' => 'Help Desk',
        'navigation_icon' => 'heroicon-o-cog-6-tooth',
        'resources' => [
            'ticket' => \JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\TicketResource::class,
            'department' => \JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\DepartmentResource::class,
            'category' => \JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\CategoryResource::class,
            'canned_response' => \JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\CannedResponseResource::class,
            'email_channel' => \JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\EmailChannelResource::class,
        ],
        'widgets' => [
            \JeffersonGoncalves\FilamentHelpDesk\Admin\Widgets\TicketsByPriorityWidget::class,
            \JeffersonGoncalves\FilamentHelpDesk\Admin\Widgets\TicketStatsOverviewWidget::class,
        ],
    ],
];
```

### Customizing Resources

Override any resource by pointing to your own class in the config:

```php
'user' => [
    'resource' => \App\Filament\User\Resources\CustomTicketResource::class,
],
```

Your custom resource can extend the default one:

```php
namespace App\Filament\User\Resources;

use JeffersonGoncalves\FilamentHelpDesk\User\Resources\TicketResource as BaseResource;

class CustomTicketResource extends BaseResource
{
    public static function form(Form $form): Form
    {
        return $form->schema([
            ...static::getTicketFormSchema(isUser: true),
            // Add your custom fields
        ]);
    }
}
```

### Customizing Widgets

Each panel registers dashboard widgets that can be customized via the `widgets` config key. You can reorder, remove, or add your own widgets:

```php
'admin' => [
    'widgets' => [
        \JeffersonGoncalves\FilamentHelpDesk\Admin\Widgets\TicketStatsOverviewWidget::class,
        // Remove TicketsByPriorityWidget by not including it
        \App\Filament\Widgets\CustomDashboardWidget::class, // Add your own
    ],
],
```

To disable all widgets for a panel, set it to an empty array:

```php
'user' => [
    'widgets' => [],
],
```

### Disabling Resources

You can disable any resource by removing or commenting out its key in the config file. An admin resource whose config key is not present, or is `null`, is not registered: its navigation item, pages and routes are gone.

For example, to disable the email channel resource in the admin panel:

```php
'admin' => [
    'resources' => [
        'ticket' => \JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\TicketResource::class,
        'department' => \JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\DepartmentResource::class,
        'category' => \JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\CategoryResource::class,
        'canned_response' => \JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\CannedResponseResource::class,
        // 'email_channel' => \JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\EmailChannelResource::class,
    ],
],
```

To disable the entire User or Operator panel resource, set the `resource` key to `null`:

```php
'user' => [
    'resource' => null, // Disables the user ticket resource
    // ...
],
'operator' => [
    'resource' => null, // Disables the operator ticket resource
    // ...
],
```

## Satellite applications (`HELPDESK_DRIVER=api`)

An application that reaches a central help desk over the signed API instead of sharing its database has no help desk tables at all. The User panel runs there unchanged:

```env
HELPDESK_DRIVER=api
HELPDESK_API_URL=https://support.example.com
HELPDESK_APP_KEY=app-a
HELPDESK_API_SECRET=a-long-random-string
```

Everything the panel needs goes through the repositories, so the list, the create form, the timeline, replies and attachment downloads work on either transport with no configuration beyond the above.

Four things differ on a satellite, each because the transport cannot honestly do otherwise:

- **The Admin and Operator panels refuse to register.** They read operator, department and canned response data that no endpoint serves. Registering either throws at boot rather than rendering empty pages.
- **Attachments are capped at `help-desk.api.max_inline_attachment`** (2 MB by default) rather than `help-desk.ticket.max_file_size`. A file travels base64 encoded inside the signed body, so it grows by a third and is held in memory on both ends.
- **Attachments download through a package route**, not a disk URL. The file sits on the central disk, which the satellite has no credentials for. The route is registered on the panel, so it is behind the same authentication as the ticket page.
- **The department, category and assignee are not shown**, and the list offers no department filter. The show response carries ids rather than records, and assignment is an operator concern not exposed to a satellite. Status, priority, search and sorting are all applied by the central application, never over the page already fetched.

Internal notes, assignment, arbitrary status changes, watchers and deletion are operator actions and are not offered. Closing and reopening your own ticket are, on both transports.

## Translations

The package includes translations for:
- English (`en`)
- Brazilian Portuguese (`pt_BR`)

To add or modify translations, publish them and edit the files in `resources/lang/vendor/filament-help-desk/`.

## Testing

```bash
composer test
```

### PHPStan

```bash
composer analyse
```

### Code Style (Pint)

```bash
composer format
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Security Vulnerabilities

Please see [SECURITY](.github/SECURITY.md) for details.

## Credits

- [Jefferson Gonçalves](https://github.com/jeffersongoncalves)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
