<?php

namespace App\Events;

use App\Models\Customer;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CustomerRegistered
{
    use Dispatchable, SerializesModels;

    public Customer $customer;

    public string $locale;

    public function __construct(Customer $customer, string $locale)
    {
        $this->customer = $customer;
        $this->locale = $locale;
    }
}
