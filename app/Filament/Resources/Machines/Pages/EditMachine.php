<?php

namespace App\Filament\Resources\Machines\Pages;

use App\Filament\Resources\Machines\MachineResource;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Schema;

class EditMachine extends EditRecord
{
    protected static string $resource = MachineResource::class;

    protected function canEditCurrentUser(): bool
    {
        return in_array(auth()->user()?->role, ['admin', 'manager'], true);
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->visible(fn (): bool => $this->canEditCurrentUser()),
        ];
    }

    public function form(Schema $schema): Schema
    {
        return parent::form($schema)
            ->disabled(fn (): bool => ! $this->canEditCurrentUser());
    }

    protected function getFormActions(): array
    {
        if (! $this->canEditCurrentUser()) {
            return [
                $this->getCancelFormAction()->label('Powrót'),
            ];
        }

        return parent::getFormActions();
    }

    protected function beforeSave(): void
    {
        if (! $this->canEditCurrentUser()) {
            Notification::make()
                ->title('Brak uprawnień')
                ->body('Nie masz uprawnień do edycji danych maszyn.')
                ->danger()
                ->send();

            $this->halt();
        }
    }
}