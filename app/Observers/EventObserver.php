<?php

namespace App\Observers;

use App\Models\Event;
use App\Services\NotificationService;

class EventObserver
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Handle the Event "created" event.
     */
    public function created(Event $event): void
    {
        // Create notifications when event is published
        if ($event->is_published) {
            $this->notificationService->createEventNotification($event);
        }
    }

    /**
     * Handle the Event "updated" event.
     */
    public function updated(Event $event): void
    {
        // Create notifications when event is published for the first time
        if ($event->is_published && $event->wasChanged('is_published')) {
            $this->notificationService->createEventNotification($event);
        }
    }
}
