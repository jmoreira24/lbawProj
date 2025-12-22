<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\Customer;

class ReviewPolicy
{
    public function create(?Customer $customer): bool
    {
        return $customer !== null;
    }

    public function update(Customer $customer, Review $review): bool
    {
        return $customer->id === $review->customer_id;
    }

    public function delete(Customer $customer, Review $review): bool
    {
        return $customer->id === $review->customer_id;
    }
}
