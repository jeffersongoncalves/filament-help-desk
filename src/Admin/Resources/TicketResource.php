<?php

declare(strict_types=1);

namespace JeffersonGoncalves\FilamentHelpDesk\Admin\Resources;

use BackedEnum;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\TicketResource\Pages;
use JeffersonGoncalves\FilamentHelpDesk\Concerns\HasTicketForm;
use JeffersonGoncalves\FilamentHelpDesk\Concerns\HasTicketInfolist;
use JeffersonGoncalves\FilamentHelpDesk\Concerns\HasTicketTable;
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

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxStack;

    public static function getNavigationGroup(): ?string
    {
        return __(config('filament-help-desk.admin.navigation_group', 'Help Desk'));
    }

    public static function getNavigationSort(): ?int
    {
        return config('filament-help-desk.admin.navigation_sort');
    }

    public static function getNavigationLabel(): string
    {
        return __('filament-help-desk::filament-help-desk.navigation.tickets');
    }

    public static function getModelLabel(): string
    {
        return __('filament-help-desk::filament-help-desk.navigation.tickets');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament-help-desk::filament-help-desk.navigation.tickets');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(null)->schema(static::getTicketFormSchema());
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns(static::getTicketTableColumns(showUser: true, showApplication: true, showCompany: true))
            ->filters(static::getTicketTableFilters(showApplication: true, showCompany: true))
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()
                    ->requiresConfirmation(),
                RestoreAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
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
                        ->action(function (Collection $records, array $data): void {
                            /** @var TicketService $ticketService */
                            $ticketService = app(TicketService::class);
                            $performer = Filament::auth()->user();

                            $records->each(function (Ticket $ticket) use ($data, $ticketService, $performer): void {
                                $ticketService->changeStatus(
                                    ticket: $ticket,
                                    newStatus: TicketStatus::from($data['status']),
                                    performer: $performer,
                                );
                            });
                        })
                        ->deselectRecordsAfterCompletion(),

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
                        ->action(function (Collection $records, array $data): void {
                            /** @var TicketService $ticketService */
                            $ticketService = app(TicketService::class);
                            $performer = Filament::auth()->user();

                            $records->each(function (Ticket $ticket) use ($data, $ticketService, $performer): void {
                                $ticketService->update(
                                    ticket: $ticket,
                                    data: ['priority' => $data['priority']],
                                    performer: $performer,
                                );
                            });
                        })
                        ->deselectRecordsAfterCompletion(),

                    BulkAction::make('assign')
                        ->label(__('filament-help-desk::filament-help-desk.actions.assign'))
                        ->icon(Heroicon::OutlinedUser)
                        ->schema([
                            Select::make('assigned_to_id')
                                ->label(__('filament-help-desk::filament-help-desk.fields.assigned_to'))
                                ->options(function (): array {
                                    $operatorModel = config('help-desk.models.operator');

                                    return $operatorModel::query()
                                        ->pluck('name', 'id')
                                        ->toArray();
                                })
                                ->searchable()
                                ->preload()
                                ->required(),
                        ])
                        ->action(function (Collection $records, array $data): void {
                            $operatorModel = config('help-desk.models.operator');
                            $operator = $operatorModel::find($data['assigned_to_id']);

                            /** @var TicketService $ticketService */
                            $ticketService = app(TicketService::class);
                            $assignedBy = Filament::auth()->user();

                            $records->each(function (Ticket $ticket) use ($operator, $ticketService, $assignedBy): void {
                                $ticketService->assign(
                                    ticket: $ticket,
                                    operator: $operator,
                                    assignedBy: $assignedBy,
                                );
                            });
                        })
                        ->deselectRecordsAfterCompletion(),

                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->columns(null)
            ->schema(static::getTicketInfolistSchema(showApplication: true, showCompany: true));
    }

    public static function shouldRegisterNavigation(): bool
    {
        return config('filament-help-desk.admin.resources.ticket') !== null;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTickets::route('/'),
            'create' => Pages\CreateTicket::route('/create'),
            'view' => Pages\ViewTicket::route('/{record}'),
            'edit' => Pages\EditTicket::route('/{record}/edit'),
        ];
    }
}
