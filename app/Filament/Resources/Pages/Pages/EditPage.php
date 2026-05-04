<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Resources\Pages\PageResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        Notification::make("Page Update")
            ->body("The Page has been successfully Updated ")
            ->success()
            ->sendToDatabase(auth()->user());

        return parent::mutateFormDataBeforeSave($data);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('saveDraft')
                ->label('Save Changes')
                ->icon('heroicon-o-document')
                ->color('gray')
                ->action(function () {
                    $this->record->update([
                        'status' => 'draft',
                    ]);

                    $this->save();
                }),
            Action::make('saveAndPublish')
                ->label('Save & Publish')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->action(function () {
                    $this->record->update([
                        'status' => 'published',
                    ]);

                    $this->save();
                }),

            Action::make('viewLive')
                ->label('View Published')
                ->icon('heroicon-o-globe-alt')
                ->url(fn() => url('/' . $this->record->slug))
                ->visible(fn() => $this->record->status === 'published')
                ->openUrlInNewTab(),
            DeleteAction::make(),

        ];
    }
}
