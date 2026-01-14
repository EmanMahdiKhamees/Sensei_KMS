<?php

namespace App\Listeners;

use App\Events\RoleCreated;
use App\Mail\RoleCreatedMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class SendRoleCreatedEmail
{
    public function handle(RoleCreated $event): void
    {
        $admins = User::role('admin')->pluck('email');

        if ($admins->isEmpty()) {
            return;
        }

        Mail::to($admins)->send(
            new RoleCreatedMail(
                $event->role,
                $event->createdBy
            )
        );
    }
}
