<?php

namespace App\Console\Commands;

use App\Mail\AppointmentReminder;
use App\Models\Appointment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendAppointmentReminders extends Command
{
    protected $signature = 'appointments:send-reminders';

    protected $description = 'Send an email reminder to patients who have an appointment tomorrow';

    public function handle(): int
    {
        $tomorrow = now()->addDay()->toDateString();

        $appointments = Appointment::with(['patient', 'doctor.user', 'doctor.specialty'])
            ->whereDate('appointment_date', $tomorrow)
            ->whereIn('status', [Appointment::STATUS_PENDING, Appointment::STATUS_CONFIRMED])
            ->whereNull('reminder_sent_at')
            ->get();

        foreach ($appointments as $appointment) {
            Mail::to($appointment->patient->email)->send(new AppointmentReminder($appointment));

            $appointment->forceFill(['reminder_sent_at' => now()])->save();
        }

        $this->info($appointments->count().' reminder(s) sent.');

        return self::SUCCESS;
    }
}