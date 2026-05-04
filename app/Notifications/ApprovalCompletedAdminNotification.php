<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApprovalCompletedAdminNotification extends Notification
{
    use Queueable;
    protected string $module;
    protected string $status;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $module, string $status)
    {
        $this->module = $module;
        $this->status = $status;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    // public function toMail(object $notifiable): MailMessage
    // {
    //     return (new MailMessage)
    //         ->subject('Approval Workflow Completed')
    //         ->line('An approval workflow has been completed.')
    //         ->line('Module: ' . ucfirst($this->module))
    //         ->line('Status: ' . strtoupper($this->status))
    //         ->action(
    //             'View Logs',
    //             url('/admin/approval-logs')
    //         )
    //         ->line('Please review the details in the dashboard.');
    // }


    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(ucfirst($this->module) . ' Approval Completed')
            ->view(
                'emails.approvals.completed-admin',
                [
                    'module'     => $this->module,
                    'status'     => $this->status,
                    'notifiable' => $notifiable,
                    'logsUrl'    => url('/admin/approval-logs'),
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
            //
        ];
    }
}
