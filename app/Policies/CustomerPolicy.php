<?php

namespace App\Policies;

use App\Models\Customer;
use Illuminate\Auth\Access\Response;

class CustomerPolicy
{
    // Customer can view any profile
    public function view(Customer $user, Customer $customer): Response
    {
        return Response::allow();
    }

    // Customer can only edit their own profile
    public function edit(Customer $user, Customer $customer): Response
    {
        return $user->id === $customer->id
            ? Response::allow()
            : Response::deny('You can only edit your own profile.');
    }
}
