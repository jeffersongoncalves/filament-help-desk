<?php

use Filament\Contracts\Plugin;
use Filament\Panel;
use JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\CannedResponseResource;
use JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\CategoryResource;
use JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\DepartmentResource;
use JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\EmailChannelResource;
use JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\TicketResource;
use JeffersonGoncalves\FilamentHelpDesk\FilamentHelpDeskAdminPlugin;
use JeffersonGoncalves\FilamentHelpDesk\FilamentHelpDeskOperatorPlugin;
use JeffersonGoncalves\FilamentHelpDesk\FilamentHelpDeskUserPlugin;

test('user plugin has correct ID', function () {
    $plugin = FilamentHelpDeskUserPlugin::make();

    expect($plugin->getId())->toBe('filament-help-desk-user');
});

test('operator plugin has correct ID', function () {
    $plugin = FilamentHelpDeskOperatorPlugin::make();

    expect($plugin->getId())->toBe('filament-help-desk-operator');
});

test('admin plugin has correct ID', function () {
    $plugin = FilamentHelpDeskAdminPlugin::make();

    expect($plugin->getId())->toBe('filament-help-desk-admin');
});

test('user plugin implements Plugin interface', function () {
    $plugin = FilamentHelpDeskUserPlugin::make();

    expect($plugin)->toBeInstanceOf(Plugin::class);
});

test('operator plugin implements Plugin interface', function () {
    $plugin = FilamentHelpDeskOperatorPlugin::make();

    expect($plugin)->toBeInstanceOf(Plugin::class);
});

test('admin plugin implements Plugin interface', function () {
    $plugin = FilamentHelpDeskAdminPlugin::make();

    expect($plugin)->toBeInstanceOf(Plugin::class);
});

test('user plugin make() returns an instance', function () {
    $plugin = FilamentHelpDeskUserPlugin::make();

    expect($plugin)->toBeInstanceOf(FilamentHelpDeskUserPlugin::class);
});

test('operator plugin make() returns an instance', function () {
    $plugin = FilamentHelpDeskOperatorPlugin::make();

    expect($plugin)->toBeInstanceOf(FilamentHelpDeskOperatorPlugin::class);
});

test('admin plugin make() returns an instance', function () {
    $plugin = FilamentHelpDeskAdminPlugin::make();

    expect($plugin)->toBeInstanceOf(FilamentHelpDeskAdminPlugin::class);
});

test('admin plugin registers every resource by default', function () {
    $panel = Panel::make()->id('admin-default');
    FilamentHelpDeskAdminPlugin::make()->register($panel);

    expect($panel->getResources())->toBe([
        TicketResource::class,
        DepartmentResource::class,
        CategoryResource::class,
        CannedResponseResource::class,
        EmailChannelResource::class,
    ]);
});

test('admin plugin leaves out a resource whose key is missing or null', function () {
    config()->set('filament-help-desk.admin.resources', [
        'ticket' => TicketResource::class,
        'department' => DepartmentResource::class,
        'category' => null,
        'canned_response' => CannedResponseResource::class,
    ]);

    $panel = Panel::make()->id('admin-disabled');
    FilamentHelpDeskAdminPlugin::make()->register($panel);

    expect($panel->getResources())->toBe([
        TicketResource::class,
        DepartmentResource::class,
        CannedResponseResource::class,
    ]);
});

test('user and operator plugins register no resource when it is null', function (string $panelId, string $plugin) {
    config()->set("filament-help-desk.{$panelId}.resource", null);

    $panel = Panel::make()->id("{$panelId}-disabled");
    $plugin::make()->register($panel);

    expect($panel->getResources())->toBe([]);
})->with([
    ['user', FilamentHelpDeskUserPlugin::class],
    ['operator', FilamentHelpDeskOperatorPlugin::class],
]);
