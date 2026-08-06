<?php

namespace App\Jobs\Contact;

use App\Mail\Contact\MailToAdmin;
use App\Models\Contact;
use App\Models\User;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AdminNotificationJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public Contact $contact) {}

    public function handle(): void
    {
        foreach (User::admins()->get() as $admin) {
            try {
                Mail::to($admin)->send(new MailToAdmin($this->contact));
                Log::info('Notice email sent to admin: '.$admin.' about contact email from: '.$this->contact->email);
            } catch (Exception $e) {
                Log::error('Error sending email to admin: '.$admin.' - '.$e->getMessage());
            }
        }
    }
}
