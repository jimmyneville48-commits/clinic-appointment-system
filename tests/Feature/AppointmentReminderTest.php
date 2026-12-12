<?php

namespace Tests\Feature;

use App\Mail\AppointmentReminder;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AppointmentReminderTest extends TestCase
{
    use RefreshDatabase;

    private function makeAppointment(string $date, string $status = Appointment::STATUS_PENDING): Appointment
    {
        $specialty = Specialty::firstOrCreate(['name' => 'Cardiology']);
        $doctorUser = User::factory()->create(['role' => User::ROLE_DOCTOR]);

        $doctor = Doctor::create([
            'user_id' => $doctorUser->id,
            'specialty_id' => $specialty->id,
            'consultation_duration' => 30,
        ]);

        $patient = User::factory()->create(['role' => User::ROLE_PATIENT]);

        return Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'appointment_date' => $date,
            'appointment_time' => '09:00',
            'status' => $status,
        ]);
    }

    public function test_a_reminder_is_sent_once_for_tomorrows_appointments_only(): void
    {
        Mail::fake();

        // Sunday 3 January 2027, 08:00: "tomorrow" is Monday 4 January.
        $this->travelTo(Carbon::parse('2027-01-03 08:00:00'));

        $tomorrow = $this->makeAppointment('2027-01-04');
        $later = $this->makeAppointment('2027-01-10');

        $this->artisan('appointments:send-reminders')->assertSuccessful();

        Mail::assertSent(AppointmentReminder::class, 1);
        Mail::assertSent(AppointmentReminder::class, fn ($mail) => $mail->hasTo($tomorrow->patient->email));

        $this->assertNotNull($tomorrow->fresh()->reminder_sent_at);
        $this->assertNull($later->fresh()->reminder_sent_at);

        // Running the command again does not send a second email.
        $this->artisan('appointments:send-reminders')->assertSuccessful();

        Mail::assertSent(AppointmentReminder::class, 1);
    }

    public function test_no_reminder_is_sent_for_cancelled_appointments(): void
    {
        Mail::fake();

        $this->travelTo(Carbon::parse('2027-01-03 08:00:00'));

        $this->makeAppointment('2027-01-04', Appointment::STATUS_CANCELLED);

        $this->artisan('appointments:send-reminders')->assertSuccessful();

        Mail::assertNothingSent();
    }

    public function test_the_email_contains_the_appointment_details(): void
    {
        $appointment = $this->makeAppointment('2027-01-04');

        (new AppointmentReminder($appointment))
            ->assertSeeInHtml('2027-01-04')
            ->assertSeeInHtml('09:00');
    }
}