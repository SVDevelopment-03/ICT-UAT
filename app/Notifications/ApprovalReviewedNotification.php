<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ApprovalReviewedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected string $module;
    protected string $status;
    protected int $recordId;
    protected ?string $remarks;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        string $module,
        string $status,
        int $recordId,
        ?string $remarks = null
    ) {
        $this->module   = $module;
        $this->status   = $status;
        $this->recordId = $recordId;
        $this->remarks  = $remarks;
    }

    /**
     * Get the notification's delivery channels.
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
    //     $mail = (new MailMessage)
    //         ->subject('Your Submission Was Reviewed')
    //         ->line('Module: ' . ucfirst($this->module))
    //         ->line('Record ID: #' . $this->recordId)
    //         ->line('Status: ' . strtoupper($this->status));

    //     if ($this->remarks) {
    //         $mail->line('Remarks: ' . $this->remarks);
    //     }

    //     return $mail
    //         ->action(
    //             'View Record',
    //             url("/admin/{$this->module}s/{$this->recordId}/edit")
    //         )
    //         ->line('Thank you.');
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

        $reviewUrl = match ($this->module) {
            'property' => \App\Filament\Resources\Properties\PropertyResource::getUrl('edit', ['record' => $this->recordId]),
            'event'    => \App\Filament\Resources\Events\EventResource::getUrl('edit', ['record' => $this->recordId]),
            'news'     => \App\Filament\Resources\News\NewsResource::getUrl('edit', ['record' => $this->recordId]),
            'career'   => \App\Filament\Resources\Careers\CareerResource::getUrl('edit', ['record' => $this->recordId]),
            default    => null,
        };

        if (!$modelClass) {
            return new MailMessage;
        }

        $record = $modelClass::find($this->recordId);

        return (new MailMessage)
            ->subject(ucfirst($this->module) . ' ' . ucfirst($this->status))
            ->view(
                'emails.approvals.reviewed',
                [
                    'record'     => $record,
                    'module'     => $this->module,
                    'status'     => $this->status,
                    'remarks'    => $this->remarks,
                    'notifiable' => $notifiable,
                    'reviewUrl'  => $reviewUrl,
                ]
            );
    }

    public function toArray(object $notifiable): array
    {
        return [
            'module'   => $this->module,
            'status'   => $this->status,
            'recordId' => $this->recordId,
            'remarks'  => $this->remarks,
        ];
    }
}
