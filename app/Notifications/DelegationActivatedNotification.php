<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class DelegationActivatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected string $module;
    protected string $fromUserName;
    protected string $reason;

    public function __construct(string $module, string $fromUserName, string $reason)
    {
        $this->module = $module;
        $this->reason = $reason;
        $this->fromUserName = $fromUserName;
    }

    // 🔹 Send both mail + database (for Filament bell)
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    // 📧 Email
    // public function toMail(object $notifiable): MailMessage
    // {
    //     return (new MailMessage)
    //         ->subject('Approval Delegation Activated')
    //         ->line("You have been delegated approval authority.")
    //         ->line("Delegated by: {$this->fromUserName}")
    //         ->line("Module: {$this->module}")
    //         ->action('View Dashboard', url('/admin'))
    //         ->line('Please review delegated approvals.');
    // }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(ucfirst($this->module) . ' Delegation Activated')
            ->view(
                'emails.approvals.delegation-activated',
                [
                    'module'       => $this->module,
                    'reason'       => $this->reason,
                    'fromUserName' => $this->fromUserName,
                    'notifiable'   => $notifiable,
                    'dashboardUrl' => url('/admin'),
                ]
            );
    }




    // 🔔 Filament Bell Notification
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Delegation Assigned',
            'message' => "You have been delegated approval for {$this->module} by {$this->fromUserName}. Reason: {$this->reason}.",
        ];
    }
}
