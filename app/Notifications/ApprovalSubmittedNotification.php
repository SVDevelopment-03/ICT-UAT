<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApprovalSubmittedNotification extends Notification
{
    use Queueable;
    protected string $module;
    protected int $recordId;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $module, int $recordId)
    {
        $this->module   = $module;
        $this->recordId = $recordId;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    // public function toMail(object $notifiable): MailMessage
    // {
    //     return (new MailMessage)
    //         ->subject('New Approval Request')
    //         ->line('Module: ' . ucfirst($this->module))
    //         ->line('Record ID: #' . $this->recordId)
    //         ->action('Review Now', url("/admin/{$this->module}s/{$this->recordId}/edit"));
    // }

    public function toMail(object $notifiable): MailMessage
    {
        $modelClass = match ($this->module) {
            'property' => \App\Models\Property::class,
            'event'    => \App\Models\Event::class,
            'news'     => \App\Models\News::class,
            'career'   => \App\Models\Career::class,
            default    => null,
        };


        if (!$modelClass) {
            return new MailMessage;
        }

        $record = $modelClass::find($this->recordId);

        $reviewUrl = match ($this->module) {
            // 'property' => \App\Filament\Resources\Properties\PropertyResource::getUrl('edit', ['record' => $this->recordId]),
            'property' => \App\Filament\Resources\Properties\PropertyResource::getUrl('index'),

            'event'    => \App\Filament\Resources\Events\EventResource::getUrl('edit', ['record' => $this->recordId]),
            'news'     => \App\Filament\Resources\News\NewsResource::getUrl('edit', ['record' => $this->recordId]),
            'career'   => \App\Filament\Resources\Careers\CareerResource::getUrl('edit', ['record' => $this->recordId]),
            default    => null,
        };

        return (new MailMessage)
            ->subject(ucfirst($this->module) . ' Approval Request')
            ->view(
                'emails.approvals.submitted',
                [
                    'record'      => $record,
                    'module'      => $this->module,
                    'notifiable'  => $notifiable,
                    'reviewUrl'   => $reviewUrl,
                ]
            );
    }





    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'module'   => $this->module,
            'recordId' => $this->recordId,
        ];
    }
}
