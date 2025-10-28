<?php

namespace App\Listeners;

use App\Events\UserNotified;
use App\Models\Notification;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class StoreNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(UserNotified $event): void
    {
        Notification::create([
            'user_id' => $event->user,
            'message' => $event->message,
            'link' => $event->link
        ]);
    }
}
