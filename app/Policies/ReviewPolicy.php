<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\Customer;

class ReviewPolicy
{
    /**
     * Only authenticated customers can create reviews
     */
    public function create(?Customer $customer): bool
    {
        return $customer !== null;
    }

    /**
     * Only the review author can edit their review
     */
    public function update(Customer $customer, Review $review): bool
    {
        return $customer->id === $review->customer_id;
    }

    /**
     * Only the review author can delete their review
     */
    public function delete(Customer $customer, Review $review): bool
    {
        return $customer->id === $review->customer_id;
    }
}
