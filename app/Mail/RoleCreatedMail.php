<?php

namespace App\Mail;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Mail\Mailable;

class RoleCreatedMail extends Mailable
{
    public function __construct(
        public Role $role,
        public User $createdBy
    ) {}

    public function build()
    {
        return $this->subject('🚨 Role جديد تم إنشاؤه')
            ->view('emails.role_created');
    }
}
