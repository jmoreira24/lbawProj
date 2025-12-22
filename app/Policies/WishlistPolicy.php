<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\Wishlist;

class WishlistPolicy
{
    public function view(Customer $customer, Wishlist $wishlist): bool
    {
        return $customer->id === $wishlist->customer_id;
    }

    public function add(Customer $customer): bool
    {
        return $customer !== null;
    }

    public function remove(Customer $customer, Wishlist $wishlist): bool
    {
        return $customer->id === $wishlist->customer_id;
    }
}
