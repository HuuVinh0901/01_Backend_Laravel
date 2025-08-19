<?php

namespace App\Observers;

use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->withProperties(['user_id' => $user->id,])
            ->log('create_user');
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->withProperties([
                'old' => $user->getOriginal(), // dữ liệu trước khi update
                'new' => $user->getChanges(),  // dữ liệu sau khi update
            ])
            ->log('update_user');
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->withProperties(['user_id' => $user->id,])
            ->log('delete_user');
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }
}
