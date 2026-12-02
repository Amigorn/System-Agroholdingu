<?php

namespace App\Filament\Resources\Tasks\Pages;

use App\Filament\Resources\Tasks\TaskResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Schema;

class EditTask extends EditRecord
{
    protected static string $resource = TaskResource::class;

    public function form(Schema $schema): Schema
    {
        return parent::form($schema)
            ->disabled(fn (): bool => auth()->user()?->role === 'worker');
    }

    protected function getFormActions(): array
    {
        if (auth()->user()?->role === 'worker') {
            return [
                $this->getCancelFormAction()->label('Powrót'),
            ];
        }

        return parent::getFormActions();
    }

    protected function beforeSave(): void
    {
        if (auth()->user()?->role === 'worker') {
            Notification::make()
                ->title('Brak uprawnień')
                ->body('Nie masz uprawnień do edycji tego zadania.')
                ->danger()
                ->send();

            $this->halt();
        }
    }
}