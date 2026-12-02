<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Tasks\TaskResource;
use App\Models\Crop;
use App\Models\Machine;
use App\Models\Resource;
use App\Models\ResourceConsumption;
use App\Models\Task;
use App\Models\TaskMachine;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema as DbSchema;

class MyTasksWidget extends BaseWidget
{
    protected static ?string $heading = 'Moje zadania do wykonania';

    protected int | string | array $columnSpan = 'full';

    public static function canView(): bool
    {
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        return in_array($user->role ?? null, ['worker', 'manager', 'admin'], true);
    }

    protected static function isSowingTask(Task $task): bool
    {
        return mb_strtolower(trim((string) $task->type)) === 'siew';
    }

    protected static function updateCropSowingDateFromTask(Task $task, string $sowingDate): void
    {
        if (! static::isSowingTask($task) || blank($task->field_id)) {
            return;
        }

        $query = Crop::query()->where('field_id', $task->field_id);

        if (! empty($task->crop_id)) {
            $query->whereKey($task->crop_id);
        } else {
            $query->orderByDesc('id')->limit(1);
        }

        $crop = $query->first();

        if ($crop && $crop->getConnection()->getSchemaBuilder()->hasColumn($crop->getTable(), 'sowing_date')) {
            $crop->update(['sowing_date' => $sowingDate]);
        }
    }

    public function table(Table $table): Table
    {
        $userId = auth()->id();

        return $table
            ->query(function () use ($userId): Builder {
                return Task::query()
                    ->with(['field', 'taskMachines'])
                    ->whereHas('taskMachines', function (Builder $subQuery) use ($userId): void {
                        $subQuery->where('user_id', $userId);
                    })
                    ->whereIn('status', ['planned', 'in_progress'])
                    ->orderByRaw("CASE WHEN status = 'in_progress' THEN 0 ELSE 1 END")
                    ->orderBy('planned_at');
            })
            ->columns([
                TextColumn::make('type')
                    ->label('Rodzaj zabiegu')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('field.name')
                    ->label('Pole')
                    ->placeholder('Brak pola')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'planned' => 'Zaplanowane',
                        'in_progress' => 'W realizacji',
                        'completed' => 'Zakończone',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'planned' => 'info',
                        'in_progress' => 'warning',
                        'completed' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('planned_at')
                    ->label('Planowany start')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->recordActions([
                Action::make('startTask')
                    ->label('Rozpocznij')
                    ->icon('heroicon-m-play')
                    ->color('success')
                    ->visible(fn (Task $record): bool => $record->status === 'planned')
                    ->requiresConfirmation()
                    ->modalHeading('Rozpocząć zadanie?')
                    ->modalDescription(fn (Task $record): string => "Czy na pewno chcesz rozpocząć zadanie „{$record->type}”?")
                    ->modalSubmitActionLabel('Tak, rozpocznij')
                    ->action(function (Task $record): void {
                        $updates = [
                            'status' => 'in_progress',
                        ];

                        if (blank($record->started_at)) {
                            $updates['started_at'] = now();
                        }

                        $record->update($updates);

                        Notification::make()
                            ->title('Zadanie rozpoczęte')
                            ->body("Zadanie „{$record->type}” jest teraz w realizacji.")
                            ->success()
                            ->send();
                    }),

                Action::make('completeTask')
                    ->label('Zakończ')
                    ->icon('heroicon-m-check-circle')
                    ->button()
                    ->color('success')
                    ->visible(fn (Task $record): bool => $record->status === 'in_progress')
                    ->modalHeading('Zakończenie zadania i rozliczenie zasobów')
                    ->modalDescription('Wprowadź zużyte paliwo oraz inne materiały. Spowoduje to zwolnienie przypisanych maszyn i operatorów.')
                    ->modalSubmitActionLabel('Zakończ zadanie')
                    ->form([
                        TextInput::make('fuel_liters')
                            ->label('Zużyte paliwo (litry)')
                            ->numeric()
                            ->step('0.01')
                            ->placeholder('Wpisz ilość zużytego paliwa ON')
                            ->rules(['required', 'numeric', 'min:0.01'])
                            ->validationMessages([
                                'required' => 'Pole zużyte paliwo jest wymagane.',
                                'numeric' => 'Wartość musi być liczbą.',
                                'min' => 'Ilość paliwa musi wynosić co najmniej 0.01 litra.',
                            ])
                            ->required()
                            ->columnSpanFull(),

                        Repeater::make('consumptions')
                            ->label('Inne zużyte surowce / materiały')
                            ->schema([
                                Select::make('resource_id')
                                    ->label('Surowiec')
                                    ->options(function () {
                                        return Resource::query()
                                            ->whereNot(function (Builder $q): void {
                                                $q->whereRaw('LOWER(name) LIKE ?', ['%paliwo%'])
                                                    ->orWhereRaw('LOWER(name) LIKE ?', ['%olej napędowy%'])
                                                    ->orWhereRaw('LOWER(name) LIKE ?', ['%diesel%'])
                                                    ->orWhere('name', 'LIKE', '% ON')
                                                    ->orWhere('name', '=', 'ON');

                                                if (DbSchema::hasColumn('resources', 'type')) {
                                                    $q->orWhereRaw('LOWER(type) = ?', ['paliwo']);
                                                }
                                            })
                                            ->orderBy('name')
                                            ->pluck('name', 'id');
                                    })
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->validationMessages([
                                        'required' => 'Pole surowiec jest wymagane.',
                                    ])
                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                                    ->live()
                                    ->afterStateUpdated(function ($state, callable $set): void {
                                        if (! $state) {
                                            $set('unit_symbol', '');

                                            return;
                                        }

                                        $resource = Resource::with('unit')->find($state);
                                        $symbol = $resource?->unit?->symbol ?? 'szt';
                                        $set('unit_symbol', $symbol);
                                    })
                                    ->columnSpan(['default' => 12, 'md' => 6]),

                                TextInput::make('quantity')
                                    ->label('Zużyta ilość')
                                    ->numeric()
                                    ->step('0.01')
                                    ->rules(['numeric', 'min:0.01'])
                                    ->validationMessages([
                                        'required' => 'Pole ilość jest wymagane.',
                                        'numeric' => 'Wartość musi być liczbą.',
                                        'min' => 'Zużyta ilość musi wynosić co najmniej 0.01.',
                                    ])
                                    ->required()
                                    ->default(1)
                                    ->columnSpan(['default' => 6, 'md' => 4]),

                                TextInput::make('unit_symbol')
                                    ->label('Jednostka')
                                    ->readOnly()
                                    ->dehydrated(false)
                                    ->placeholder('-')
                                    ->columnSpan(['default' => 6, 'md' => 2]),
                            ])
                            ->columns(12)
                            ->addActionLabel('Dodaj kolejny surowiec')
                            ->columnSpanFull(),
                    ])
                    ->action(function (Task $record, array $data): void {
                        $completedAt = now();
                        $sowingUpdated = false;

                        DB::transaction(function () use ($record, $data, $completedAt, &$sowingUpdated): void {
                            if (! empty($data['fuel_liters']) && (float) $data['fuel_liters'] > 0) {
                                $fuelResource = Resource::query()
                                    ->where(function (Builder $q): void {
                                        $q->where('name', 'LIKE', '%paliwo%')
                                            ->orWhere('name', 'LIKE', '%ON%')
                                            ->orWhere('name', 'LIKE', '%diesel%');
                                    })
                                    ->first();

                                if ($fuelResource) {
                                    ResourceConsumption::create([
                                        'task_id' => $record->id,
                                        'resource_id' => $fuelResource->id,
                                        'quantity' => (float) $data['fuel_liters'],
                                    ]);
                                }
                            }

                            if (! empty($data['consumptions'])) {
                                foreach ($data['consumptions'] as $item) {
                                    ResourceConsumption::create([
                                        'task_id' => $record->id,
                                        'resource_id' => $item['resource_id'],
                                        'quantity' => (float) $item['quantity'],
                                    ]);
                                }
                            }

                            $record->update([
                                'status' => 'completed',
                                'started_at' => $record->started_at ?? $record->planned_at ?? $completedAt,
                                'completed_at' => $completedAt,
                            ]);

                            static::updateCropSowingDateFromTask(
                                $record,
                                $completedAt->toDateString()
                            );

                            if (static::isSowingTask($record) && ! empty($record->field_id)) {
                                $sowingUpdated = true;
                            }

                            $releaseMachineIfFree = function (?int $machineId) use ($record): void {
                                if (! $machineId) {
                                    return;
                                }

                                $stillInUse = TaskMachine::query()
                                    ->where(function (Builder $q) use ($machineId): void {
                                        $q->where('tractor_id', $machineId)
                                            ->orWhere('machine_id', $machineId);
                                    })
                                    ->where('task_id', '!=', $record->id)
                                    ->whereHas('task', fn (Builder $tq) => $tq->where('status', 'in_progress'))
                                    ->exists();

                                if (! $stillInUse) {
                                    Machine::whereKey($machineId)->update(['status' => 'available']);
                                }
                            };

                            $record->loadMissing('taskMachines');

                            foreach ($record->taskMachines as $tm) {
                                $releaseMachineIfFree($tm->tractor_id ? (int) $tm->tractor_id : null);
                                $releaseMachineIfFree($tm->machine_id ? (int) $tm->machine_id : null);
                            }
                        });

                        $body = 'Paliwo i surowce rozliczone!';
                        if ($sowingUpdated) {
                            $fieldName = $record->field?->name ?? ("Pole #{$record->field_id}");
                            $body .= " Zaktualizowano datę siewu dla pola „{$fieldName}”.";
                        }

                        Notification::make()
                            ->title('Zadanie zakończone')
                            ->body($body)
                            ->success()
                            ->send();
                    }),

                Action::make('open')
                    ->label('Szczegóły')
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (Task $record): string => TaskResource::getUrl('edit', ['record' => $record])),
            ]);
    }
}