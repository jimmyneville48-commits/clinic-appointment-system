<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Availability;
use App\Models\Doctor;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AppointmentRulesTest extends TestCase
{
    use RefreshDatabase;

    private Doctor $doctor;

    protected function setUp(): void
    {
        parent::setUp();

        // Fixed "now": Wednesday 30 December 2026, 10:00.
        $this->travelTo(Carbon::parse('2026-12-30 10:00:00'));

        $specialty = Specialty::create(['name' => 'Cardiology']);
        $doctorUser = User::factory()->create(['role' => User::ROLE_DOCTOR]);

        $this->doctor = Doctor::create([
            'user_id' => $doctorUser->id,
            'specialty_id' => $specialty->id,
            'consultation_duration' => 30,
        ]);

        // The doctor works on Mondays, from 08:00 to 12:00.
        Availability::create([
            'doctor_id' => $this->doctor->id,
            'day_of_week' => 1,
            'start_time' => '08:00',
            'end_time' => '12:00',
        ]);
    }

    private function patient(): User
    {
        return User::factory()->create(['role' => User::ROLE_PATIENT]);
    }

    private function book(User $patient, string $time, string $date = '2027-01-04')
    {
        return $this->actingAs($patient)->post('/appointments', [
            'doctor_id' => $this->doctor->id,
            'appointment_date' => $date,
            'appointment_time' => $time,
            'reason' => 'Check-up',
        ]);
    }

    private function appointmentFor(User $patient, string $time): Appointment
    {
        return Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $this->doctor->id,
            'appointment_date' => '2027-01-04',
            'appointment_time' => $time,
            'status' => Appointment::STATUS_PENDING,
        ]);
    }

    public function test_a_patient_can_book_a_free_slot(): void
    {
        $response = $this->book($this->patient(), '09:00');

        $response->assertRedirect(route('appointments.index'));
        $this->assertSame(1, Appointment::count());
        $this->assertSame('pending', Appointment::first()->status);
    }

    public function test_a_patient_cannot_book_outside_the_doctors_availability(): void
    {
        $patient = $this->patient();

        // After the doctor's hours (Monday 4 January 2027).
        $this->book($patient, '13:00')->assertSessionHas('error');

        // On a day when the doctor does not work (Tuesday 5 January 2027).
        $this->book($patient, '09:00', '2027-01-05')->assertSessionHas('error');

        $this->assertSame(0, Appointment::count());
    }

    public function test_a_slot_cannot_be_booked_twice(): void
    {
        $this->appointmentFor($this->patient(), '09:00');

        $this->book($this->patient(), '09:00')->assertSessionHas('error');

        $this->assertSame(1, Appointment::count());
    }

    public function test_a_cancelled_slot_can_be_booked_again(): void
    {
        $first = $this->appointmentFor($this->patient(), '09:00');
        $first->update(['status' => Appointment::STATUS_CANCELLED]);

        $this->book($this->patient(), '09:00')->assertRedirect(route('appointments.index'));

        $this->assertSame(2, Appointment::count());
    }

    public function test_a_patient_cannot_book_in_the_past(): void
    {
        // Monday 4 January 2027, 10:00: the 09:00 slot has already started.
        $this->travelTo(Carbon::parse('2027-01-04 10:00:00'));

        $this->book($this->patient(), '09:00')->assertSessionHas('error');

        $this->assertSame(0, Appointment::count());
    }

    public function test_cancellation_is_refused_less_than_24_hours_before(): void
    {
        $patient = $this->patient();
        $appointment = $this->appointmentFor($patient, '09:00');

        // 23 hours before the start: Sunday 3 January 2027, 10:00.
        $this->travelTo(Carbon::parse('2027-01-03 10:00:00'));

        $this->actingAs($patient)
            ->patch(route('appointments.cancel', $appointment))
            ->assertSessionHas('error');

        $this->assertSame('pending', $appointment->fresh()->status);
    }

    public function test_cancellation_is_accepted_more_than_24_hours_before(): void
    {
        $patient = $this->patient();
        $appointment = $this->appointmentFor($patient, '09:00');

        // 47 hours before the start: Saturday 2 January 2027, 10:00.
        $this->travelTo(Carbon::parse('2027-01-02 10:00:00'));

        $this->actingAs($patient)
            ->patch(route('appointments.cancel', $appointment))
            ->assertSessionHas('status');

        $this->assertSame('cancelled', $appointment->fresh()->status);
    }

    public function test_a_patient_cannot_cancel_another_patients_appointment(): void
    {
        $appointment = $this->appointmentFor($this->patient(), '09:00');

        $this->actingAs($this->patient())
            ->patch(route('appointments.cancel', $appointment))
            ->assertForbidden();
    }

    public function test_a_doctor_can_only_confirm_their_own_appointments(): void
    {
        $appointment = $this->appointmentFor($this->patient(), '09:00');

        // The doctor of the appointment confirms it.
        $this->actingAs($this->doctor->user)
            ->patch(route('doctor.appointments.confirm', $appointment))
            ->assertSessionHas('status');

        $this->assertSame('confirmed', $appointment->fresh()->status);

        // Another doctor is refused.
        $otherSpecialty = Specialty::create(['name' => 'Pediatrics']);
        $otherUser = User::factory()->create(['role' => User::ROLE_DOCTOR]);

        Doctor::create([
            'user_id' => $otherUser->id,
            'specialty_id' => $otherSpecialty->id,
            'consultation_duration' => 30,
        ]);

        $this->actingAs($otherUser)
            ->patch(route('doctor.appointments.refuse', $appointment))
            ->assertForbidden();
    }
}