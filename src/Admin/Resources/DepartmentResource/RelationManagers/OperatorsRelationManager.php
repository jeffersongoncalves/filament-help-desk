<?php

declare(strict_types=1);

namespace JeffersonGoncalves\FilamentHelpDesk\Admin\Resources\DepartmentResource\RelationManagers;

use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Collection;
use stdClass;

/**
 * Lists the department's operators without joining the pivot table.
 *
 * The pivot lives on the help desk connection and the operators on their own,
 * which may be another database or another server entirely: a join between
 * them cannot work there. The pivot rows are read on the help desk connection,
 * and the operators are loaded by key on theirs.
 */
class OperatorsRelationManager extends RelationManager
{
    protected static string $relationship = 'operators';

    protected static ?string $title = null;

    /** @var Collection<int|string, stdClass>|null Pivot rows keyed by operator id, for this request. */
    protected ?Collection $pivotRows = null;

    public static function getTitle($ownerRecord, string $pageClass): string
    {
        return __('filament-help-desk::filament-help-desk.resource.department.relation_managers.operators');
    }

    /** @return class-string<Model> */
    protected function operatorModel(): string
    {
        return config('help-desk.models.operator');
    }

    protected function pivotQuery(): QueryBuilder
    {
        return $this->getOwnerRecord()->getConnection()
            ->table('help_desk_department_operator')
            ->where('department_id', $this->getOwnerRecord()->getKey())
            ->where('operator_type', (new ($this->operatorModel()))->getMorphClass());
    }

    /** @return Collection<int|string, stdClass> */
    protected function pivotRows(): Collection
    {
        return $this->pivotRows ??= $this->pivotQuery()->get()->keyBy('operator_id');
    }

    protected function pivotRow(Model $operator): ?stdClass
    {
        return $this->pivotRows()->get($operator->getKey());
    }

    protected function emailEnabled(Model $operator): bool
    {
        return (bool) ($this->pivotRow($operator)->email_notifications ?? true);
    }

    /** @param  array<int|string>  $operatorIds */
    protected function updatePivot(array $operatorIds, ?array $values = null): void
    {
        $query = $this->pivotQuery()->whereIn('operator_id', $operatorIds);

        $values === null ? $query->delete() : $query->update([...$values, 'updated_at' => now()]);

        $this->pivotRows = null;
    }

    public function table(Table $table): Table
    {
        return $table
            // Not the relationship: its query would join across connections.
            ->relationship(null)
            ->query(fn (): Builder => $this->operatorModel()::query()->whereKey($this->pivotRows()->keys()->all()))
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')
                    ->label(__('filament-help-desk::filament-help-desk.fields.name'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label(__('filament-help-desk::filament-help-desk.fields.email'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('role')
                    ->label(__('filament-help-desk::filament-help-desk.fields.role'))
                    ->getStateUsing(fn (Model $record): string => $this->pivotRow($record)->role ?? 'operator')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'manager' => 'success',
                        default => 'info',
                    }),

                IconColumn::make('email_notifications')
                    ->label(__('filament-help-desk::filament-help-desk.fields.email_notifications'))
                    ->getStateUsing(fn (Model $record): bool => $this->emailEnabled($record))
                    ->boolean(),
            ])
            ->headerActions([
                Action::make('attach')
                    ->label(__('filament-actions::attach.single.label'))
                    ->modalHeading(fn (): string => __('filament-actions::attach.single.modal.heading', ['label' => static::getTitle($this->getOwnerRecord(), $this->getPageClass())]))
                    ->modalSubmitActionLabel(__('filament-actions::attach.single.modal.actions.attach.label'))
                    ->color('gray')
                    ->schema([
                        Select::make('recordId')
                            ->label(__('filament-help-desk::filament-help-desk.fields.operator'))
                            ->options(fn (): array => $this->operatorModel()::query()
                                ->whereKeyNot($this->pivotRows()->keys()->all())
                                ->pluck('name', (new ($this->operatorModel()))->getKeyName())
                                ->all())
                            ->searchable()
                            ->required(),

                        Select::make('role')
                            ->label(__('filament-help-desk::filament-help-desk.fields.role'))
                            ->options([
                                'operator' => __('filament-help-desk::filament-help-desk.enums.department_role.operator'),
                                'manager' => __('filament-help-desk::filament-help-desk.enums.department_role.manager'),
                            ])
                            ->default('operator')
                            ->required(),

                        Toggle::make('email_notifications')
                            ->label(__('filament-help-desk::filament-help-desk.fields.email_notifications'))
                            ->default(true),
                    ])
                    ->action(function (array $data): void {
                        $this->pivotQuery()->insert([
                            'department_id' => $this->getOwnerRecord()->getKey(),
                            'operator_type' => (new ($this->operatorModel()))->getMorphClass(),
                            'operator_id' => $data['recordId'],
                            'role' => $data['role'],
                            'email_notifications' => (bool) $data['email_notifications'],
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        $this->pivotRows = null;
                    })
                    ->successNotificationTitle(__('filament-actions::attach.single.notifications.attached.title')),
            ])
            ->recordActions([
                Action::make('toggleEmailNotifications')
                    ->label(fn (Model $record): string => $this->emailEnabled($record)
                        ? __('filament-help-desk::filament-help-desk.actions.disable_email_notifications')
                        : __('filament-help-desk::filament-help-desk.actions.enable_email_notifications'))
                    ->icon(fn (Model $record): string => $this->emailEnabled($record) ? 'heroicon-o-bell-slash' : 'heroicon-o-bell')
                    ->color('gray')
                    ->action(fn (Model $record) => $this->updatePivot([$record->getKey()], [
                        'email_notifications' => ! $this->emailEnabled($record),
                    ])),

                Action::make('detach')
                    ->label(__('filament-actions::detach.single.label'))
                    ->icon(Heroicon::XMark)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(fn (Model $record) => $this->updatePivot([$record->getKey()]))
                    ->successNotificationTitle(__('filament-actions::detach.single.notifications.detached.title')),
            ])
            ->toolbarActions([
                BulkAction::make('detach')
                    ->label(__('filament-actions::detach.multiple.label'))
                    ->icon(Heroicon::XMark)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(fn (EloquentCollection $records) => $this->updatePivot($records->modelKeys()))
                    ->deselectRecordsAfterCompletion()
                    ->successNotificationTitle(__('filament-actions::detach.multiple.notifications.detached.title')),
            ]);
    }
}
