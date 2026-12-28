<?php

declare(strict_types=1);

namespace JeffersonGoncalves\FilamentHelpDesk;

use Filament\Contracts\Plugin;
use Filament\Panel;
use JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\CannedResponseResource;
use JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\CategoryResource;
use JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\DepartmentResource;
use JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\EmailChannelResource;
use JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\TicketResource;
use JeffersonGoncalves\FilamentHelpDesk\Exceptions\UnsupportedDriverException;

class FilamentHelpDeskAdminPlugin implements Plugin
{
    public function getId(): string
    {
        return 'filament-help-desk-admin';
    }

    public function register(Panel $panel): void
    {
        if (Driver::isApi()) {
            throw UnsupportedDriverException::operatorPanel('Admin');
        }

        $resources = config('filament-help-desk.admin.resources', [
            'ticket' => TicketResource::class,
            'department' => DepartmentResource::class,
            'category' => CategoryResource::class,
            'canned_response' => CannedResponseResource::class,
            'email_channel' => EmailChannelResource::class,
        ]);

        // A key that is missing or null disables the resource, as the README says.
        $panel->resources(array_values(array_filter([
            $resources['ticket'] ?? null,
            $resources['department'] ?? null,
            $resources['category'] ?? null,
            $resources['canned_response'] ?? null,
            $resources['email_channel'] ?? null,
        ])));

        $panel->widgets(config('filament-help-desk.admin.widgets', []));
    }

    public function boot(Panel $panel): void
    {
        //
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }
}
