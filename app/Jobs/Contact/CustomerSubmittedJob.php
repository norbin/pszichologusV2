<?php

namespace App\Jobs\Contact;

use App\Mail\Contact\Submitted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class CustomerSubmittedJob implements ShouldQueue
{
    use Queueable;

    protected $customer;

    public function __construct($customer)
    {
        $this->customer = $customer;
    }

    public function handle()
    {
        try {
            // Send email to User
            Mail::to($this->customer->email)
                ->send(new Submitted($this->customer));

            Log::info('New customer email message from: '.$this->customer->email);
        } catch (\Exception $e) {
            Log::error('Error sending email to customer: '.$e->getMessage());
        }

    }
}
