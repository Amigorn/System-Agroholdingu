<?php

namespace App\Filament\Resources\Tasks\Pages;

use App\Filament\Resources\Tasks\TaskResource;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateTask extends CreateRecord
{
    protected static string $resource = TaskResource::class;

    public bool $confirmedCompleted = false;

    protected function isStatusCompleted(): bool
    {
        $rawState = $this->form->getRawState();
        $status = $rawState['status'] ?? ($this->data['status'] ?? null);

        if ($status instanceof BackedEnum) {
            $status = $status->value;
        }

        return (string) $status === 'completed';
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('create')
                ->label(__('filament-panels::resources/pages/create-record.form.actions.create.label'))
                ->keyBindings(['mod+s'])
                ->action(function (): void {
                    if ($this->isStatusCompleted() && ! $this->confirmedCompleted) {
                        $this->replaceMountedAction('confirmCompletedCreate');

                        return;
                    }

                    $this->confirmedCompleted = false;
                    $this->create();
                }),
            ...(static::canCreateAnother() ? [$this->getCreateAnotherFormAction()] : []),
            $this->getCancelFormAction(),
        ];
    }

    public function confirmCompletedCreateAction(): Action
    {
        return Action::make('confirmCompletedCreate')
            ->modalHeading('Zadanie ze statusem „Zakończone”')
            ->modalDescription('Czy na pewno chcesz utworzyć to zadanie od razu jako zakończone? Upewnij się, że daty i dane zadania są poprawne.')
            ->modalSubmitActionLabel('Tak, utwórz jako zakończone')
            ->action(function (): void {
                $this->confirmedCompleted = true;
                $this->create();
            });
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->title('Zadanie utworzone — dodaj zestaw roboczy')
            ->body('Przypisz co najmniej jeden zestaw roboczy, aby zadanie było kompletne i gotowe do rozpoczęcia.')
            ->warning();
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('edit', [
            'record' => $this->record,
        ]);
    }
}