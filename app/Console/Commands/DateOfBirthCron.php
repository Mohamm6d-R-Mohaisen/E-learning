<?php

namespace App\Console\Commands;

use App\Models\Student;
use App\Notifications\BirthdayNotification;
use App\Notifications\PaymentReminderNotification;
use App\Traits\SendSmsMessageTrait;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Twilio\Rest\Client;

class DateOfBirthCron extends Command
{
    use SendSmsMessageTrait;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'DateOfBirth:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = now();
        $students = Student::whereMonth('date_of_birth', $today->month)
                            ->whereDay('date_of_birth', $today->day)->get();

        foreach ($students as $student) {
            DB::table('cron_job_tests')->insert([
                'cron_job_name' => 'DateOfBirth',
                'created_at' => now()
            ]);

            // $phone = $student->phone_code . $student->phone;
            // $this->sendMobileMessage('Happy Birthday', $phone);

            if (filter_var($student->email, FILTER_VALIDATE_EMAIL)) {

                $student->notify(new BirthdayNotification($student));

            }

        }
    }
}
