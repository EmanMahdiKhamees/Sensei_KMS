<?php

namespace App\Events;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RoleCreated
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Role $role,
        public User $createdBy
    ) {}
}
