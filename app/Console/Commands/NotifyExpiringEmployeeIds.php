<?php

namespace App\Console\Commands;

use App\Services\EmployeeIdExpiryNotifier;
use Illuminate\Console\Command;

class NotifyExpiringEmployeeIds extends Command
{
    protected $signature = 'employees:notify-expiring-ids';

    protected $description = 'Send database notifications for employees whose ID expires within 30 days or has already expired.';

    public function handle(EmployeeIdExpiryNotifier $notifier): int
    {
        $sent = $notifier->notifyAll();

        $this->info("Sent {$sent} ID expiry notification(s).");

        return self::SUCCESS;
    }
}
