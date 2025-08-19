<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Spatie\Activitylog\Models\Activity;

class LogAuthenticationEvents
{
    /**
     * Handle the event.
     */
    public function handle(Login|Logout $event): void
    {
        if ($event->user) {
            /** @var \App\Models\User $user */
            $user = $event->user;

            if ($event instanceof Login) {
                activity()
                    ->causedBy($user)
                    ->log('User logged in');
            } elseif ($event instanceof Logout) {
                activity()
                    ->causedBy($user)
                    ->log('User logged out');
            }
        }
    }
}
