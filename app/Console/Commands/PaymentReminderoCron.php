<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\Student;
use App\Notifications\PaymentReminderNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PaymentReminderoCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'PaymentReminder:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remind the students that does not paid this month';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $invoices = Invoice::whereMonth('created_at', '<=', Carbon::now()->subMonth()->month)
                            ->where('amount', '<=', 1)->get();

        foreach ($invoices as $invoice) {
            DB::table('cron_job_tests')->insert([
                'cron_job_name' => 'PaymentReminder',
                'created_at' => now()
            ]);

            $student = $invoice->order->student;

            if (filter_var($student->email, FILTER_VALIDATE_EMAIL)) {

            $invoice->order->student->notify(new PaymentReminderNotification($student));

            }
        }
    }
}
