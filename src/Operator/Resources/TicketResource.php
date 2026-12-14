<?php

declare(strict_types=1);

namespace JeffersonGoncalves\FilamentHelpDesk\Operator\Resources;

use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Panel;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use JeffersonGoncalves\FilamentHelpDesk\Concerns\HasTicketForm;
use JeffersonGoncalves\FilamentHelpDesk\Concerns\HasTicketInfolist;
use JeffersonGoncalves\FilamentHelpDesk\Concerns\HasTicketTable;
use JeffersonGoncalves\FilamentHelpDesk\Operator\Resources\TicketResource\Pages;
use JeffersonGoncalves\HelpDesk\Enums\TicketPriority;
use JeffersonGoncalves\HelpDesk\Enums\TicketStatus;
use JeffersonGoncalves\HelpDesk\Models\Ticket;
use JeffersonGoncalves\HelpDesk\Services\TicketService;

class TicketResource extends Resource
{
    use HasTicketForm;
    use HasTicketInfolist;
    use HasTicketTable;

    protected static ?string $model = Ticket::class;

    protected static ?string $recordRouteKeyName = 'uuid';

    public static function getNavigationGroup(): ?string
    {
        return __(config('filament-help-desk.operator.navigation_group', 'Help Desk'));
    }

    public static function getNavigationIcon(): string|BackedEnum|null
    {
        return config('filament-help-desk.operator.navigation_icon', Heroicon::OutlinedInboxStack);
    }

    public static function getNavigationSort(): ?int
    {
        return config('filament-help-desk.operator.navigation_sort');
    }

    public static function getNavigationLabel(): string
    {
        return config('filament-help-desk.operator.navigation_label')
            ?? __('filament-help-desk::filament-help-desk.navigation.tickets');
    }

    public static function getModelLabel(): string
    {
        return __('filament-help-desk::filament-help-desk.navigation.tickets');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament-help-desk::filament-help-desk.navigation.tickets');
    }

    public static function getSlug(?Panel $panel = null): string
    {
        return config('filament-help-desk.operator.slug', 'tickets');
    }

    public static function getNavigationBadge(): ?string
    {
        $user = Filament::auth()->user();

        $count = Ticket::query()
            ->where('assigned_to_type', $user->getMorphClass())
            ->where('assigned_to_id', $user->getAuthIdentifier())
            ->open()
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(null)
            ->schema(static::getTicketEditFormSchema());
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns(static::getTicketTableColumns(showUser: true, showApplication: true, showCompany: true))
            ->filters(static::getTicketTableFilters(showApplication: true, showCompany: true))
            ->defaultSort('created_at', 'desc')
            ->emptyStateIcon(Heroicon::OutlinedInboxStack)
            ->emptyStateHeading(fn (Pages\ListTickets $livewire): string => match ($livewire->activeTab) {
                'my' => __('filament-help-desk::filament-help-desk.empty_states.operator_my_heading'),
                'unassigned' => __('filament-help-desk::filament-help-desk.empty_states.operator_unassigned_heading'),
                default => __('filament-help-desk::filament-help-desk.empty_states.operator_all_heading'),
            })
            ->emptyStateDescription(fn (Pages\ListTickets $livewire): string => match ($livewire->activeTab) {
                'my' => __('filament-help-desk::filament-help-desk.empty_states.operator_my_description'),
                'unassigned' => __('filament-help-desk::filament-help-desk.empty_states.operator_unassigned_description'),
                default => __('filament-help-desk::filament-help-desk.empty_states.operator_all_description'),
            })
            ->recordActions([
                Action::make('claim')
                    ->label(__('filament-help-desk::filament-help-desk.actions.assign_to_me'))
                    ->icon(Heroicon::OutlinedUserPlus)
                    ->color('primary')
                    ->visible(fn (Ticket $record): bool => is_null($record->assigned_to_id))
                    ->action(function (Ticket $record): void {
                        /** @var TicketService $ticketService */
                        $ticketService = app(TicketService::class);
                        $operator = Filament::auth()->user();

                        $ticketService->assign(
                            ticket: $record,
                            operator: $operator,
                            assignedBy: $operator,
                        );

                        Notification::make()
                            ->title(__('filament-help-desk::filament-help-desk.notifications.ticket_assigned'))
                            ->success()
                            ->send();
                    }),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkAction::make('assign_to_me')
                    ->label(__('filament-help-desk::filament-help-desk.actions.assign_to_me'))
                    ->icon(Heroicon::OutlinedUserPlus)
                    ->requiresConfirmation()
                    ->deselectRecordsAfterCompletion()
                    ->action(function (Collection $records): void {
                        /** @var TicketService $ticketService */
                        $ticketService = app(TicketService::class);
                        $operator = Filament::auth()->user();

                        foreach ($records as $record) {
                            $ticketService->assign($record, $operator, $operator);
                        }

                        Notification::make()
                            ->title(__('filament-help-desk::filament-help-desk.notifications.ticket_assigned'))
                            ->success()
                            ->send();
                    }),

                BulkAction::make('change_status')
                    ->label(__('filament-help-desk::filament-help-desk.actions.change_status'))
                    ->icon(Heroicon::OutlinedArrowPath)
                    ->schema([
                        Select::make('status')
                            ->label(__('filament-help-desk::filament-help-desk.fields.status'))
                            ->options(
                                collect(TicketStatus::cases())
                                    ->mapWithKeys(fn (TicketStatus $status): array => [
                                        $status->value => $status->label(),
                                    ])
                                    ->toArray()
                            )
                            ->required(),
                    ])
                    ->deselectRecordsAfterCompletion()
                    ->action(function (Collection $records, array $data): void {
                        /** @var TicketService $ticketService */
                        $ticketService = app(TicketService::class);
                        $newStatus = TicketStatus::from($data['status']);
                        $performer = Filament::auth()->user();

                        foreach ($records as $record) {
                            if ($record->status->canTransitionTo($newStatus)) {
                                $ticketService->changeStatus($record, $newStatus, $performer);
                            }
                        }

                        Notification::make()
                            ->title(__('filament-help-desk::filament-help-desk.notifications.status_changed'))
                            ->success()
                            ->send();
                    }),

                BulkAction::make('change_priority')
                    ->label(__('filament-help-desk::filament-help-desk.actions.change_priority'))
                    ->icon(Heroicon::OutlinedFlag)
                    ->schema([
                        Select::make('priority')
                            ->label(__('filament-help-desk::filament-help-desk.fields.priority'))
                            ->options(
                                collect(TicketPriority::cases())
                                    ->mapWithKeys(fn (TicketPriority $priority): array => [
                                        $priority->value => $priority->label(),
                                    ])
                                    ->toArray()
                            )
                            ->required(),
                    ])
                    ->deselectRecordsAfterCompletion()
                    ->action(function (Collection $records, array $data): void {
                        /** @var TicketService $ticketService */
                        $ticketService = app(TicketService::class);
                        $performer = Filament::auth()->user();

                        foreach ($records as $record) {
                            $ticketService->update($record, ['priority' => $data['priority']], $performer);
                        }

                        Notification::make()
                            ->title(__('filament-help-desk::filament-help-desk.notifications.priority_changed'))
                            ->success()
                            ->send();
                    }),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->columns(null)
            ->schema(static::getTicketInfolistSchema(showApplication: true, showCompany: true));
    }

    public static function getCreateAuthorizationResponse(): Response
    {
        return Response::deny();
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return config('filament-help-desk.operator.resource') !== null;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTickets::route('/'),
            'view' => Pages\ViewTicket::route('/{record}'),
            'edit' => Pages\EditTicket::route('/{record}/edit'),
        ];
    }
}
