<?php

namespace App\Policies;

use App\Models\Administrator;
use App\Models\Customer;
use Illuminate\Auth\Access\Response;

class AdministratorPolicy
{
    // Check if user is an admin
    public function admin(Customer $user): Response
    {
        $admin = Administrator::find($user->id);
        
        return $admin !== null
            ? Response::allow()
            : Response::deny('Only administrators can perform this action.');
    }
}
