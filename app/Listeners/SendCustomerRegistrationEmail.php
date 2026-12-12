<?php

namespace App\Listeners;

use App\Events\CustomerRegistered;
use App\Mail\CustomerRegistrationMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendCustomerRegistrationEmail implements ShouldQueue
{
    public function handle(CustomerRegistered $event): void
    {
        Mail::to($event->customer->email)
            ->locale($event->locale)
            ->send(new CustomerRegistrationMail($event->customer));
    }
}
