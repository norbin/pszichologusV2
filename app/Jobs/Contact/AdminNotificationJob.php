<?php

namespace App\Jobs\Contact;

use App\Mail\Contact\ToAdmin;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AdminNotificationJob implements ShouldQueue
{
    use Queueable;

    protected $customer;

    public function __construct($customer)
    {
        $this->customer = $customer;
    }

    public function handle()
    {
        foreach (User::admins()->get() as $admin) {
            try {
                Mail::to($admin)->send(new ToAdmin($this->customer));
                Log::info('Notice email sent to admin: '.$admin.' about customer email from: '.$this->customer->email);
            } catch (\Exception $e) {
                Log::error('Error sending email to admin: '.$admin.' - '.$e->getMessage());
            }
        }
    }
}
