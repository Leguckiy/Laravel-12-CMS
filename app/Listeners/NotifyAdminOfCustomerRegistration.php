<?php

namespace App\Listeners;

use App\Events\CustomerRegistered;
use App\Mail\AdminNewCustomerRegisteredMail;
use App\Models\Setting;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;
use LogicException;

class NotifyAdminOfCustomerRegistration implements ShouldQueue
{
    public function handle(CustomerRegistered $event): void
    {
        $adminEmail = Setting::get('config_email');
        if ($adminEmail === null || trim($adminEmail) === '') {
            throw new LogicException('The config_email setting is not configured.');
        }

        Mail::to($adminEmail)
            ->locale($event->locale)
            ->send(new AdminNewCustomerRegisteredMail($event->customer));
    }
}
