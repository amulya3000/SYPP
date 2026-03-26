<?php

namespace App\Notifications;

use App\Models\Table;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class TableCreatedNotification extends Notification
{
    use Queueable;

    public function __construct(private Table $table)
    {
    }

    public function via(object $notifiable): array
    {
        if ($notifiable instanceof \Illuminate\Notifications\AnonymousNotifiable) {
            return ['mail'];
        }
        return ['database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('New Table Created')
                    ->line('Admin has just created Table: ' . $this->table->table_number . '.')
                    ->action('View System', url('/'))
                    ->line('Thank you for using Mitho Khana.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Admin created a new table',
            'message' => 'Admin has created table ' . $this->table->table_number . '.',
            'table_id' => $this->table->id,
            'table_number' => $this->table->table_number,
            'status' => $this->table->status,
        ];
    }
}
