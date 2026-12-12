<?php

namespace Tests\Feature;

use App\Models\Availability;
use App\Models\Doctor;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessAndAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    private function doctorUser(): User
    {
        $user = $this->userWithRole(User::ROLE_DOCTOR);
        $specialty = Specialty::create(['name' => 'Cardiology']);

        Doctor::create([
            'user_id' => $user->id,
            'specialty_id' => $specialty->id,
            'consultation_duration' => 30,
        ]);

        return $user;
    }

    public function test_visitors_must_log_in(): void
    {
        $this->get('/appointments')->assertRedirect(route('login'));
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_each_role_is_blocked_from_the_pages_of_other_roles(): void
    {
        $admin = $this->userWithRole(User::ROLE_ADMIN);
        $doctor = $this->userWithRole(User::ROLE_DOCTOR);
        $patient = $this->userWithRole(User::ROLE_PATIENT);

        $this->actingAs($patient)->get('/admin')->assertForbidden();
        $this->actingAs($patient)->get('/specialties')->assertForbidden();
        $this->actingAs($patient)->get('/doctor/appointments')->assertForbidden();

        $this->actingAs($doctor)->get('/admin')->assertForbidden();
        $this->actingAs($doctor)->get('/appointments')->assertForbidden();

        $this->actingAs($admin)->get('/doctor')->assertForbidden();
        $this->actingAs($admin)->get('/availabilities')->assertForbidden();
    }

    public function test_the_dashboard_redirects_each_role_to_its_own_page(): void
    {
        $this->actingAs($this->userWithRole(User::ROLE_ADMIN))
            ->get('/dashboard')
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($this->userWithRole(User::ROLE_DOCTOR))
            ->get('/dashboard')
            ->assertRedirect(route('doctor.dashboard'));

        $this->actingAs($this->userWithRole(User::ROLE_PATIENT))
            ->get('/dashboard')
            ->assertRedirect(route('patient.dashboard'));
    }

    public function test_overlapping_availabilities_are_refused(): void
    {
        $doctor = $this->doctorUser();

        $this->actingAs($doctor)
            ->post('/availabilities', [
                'day_of_week' => 1,
                'start_time' => '08:00',
                'end_time' => '12:00',
            ])
            ->assertSessionHasNoErrors();

        $this->actingAs($doctor)
            ->post('/availabilities', [
                'day_of_week' => 1,
                'start_time' => '10:00',
                'end_time' => '14:00',
            ])
            ->assertSessionHasErrors('start_time');

        $this->assertSame(1, Availability::count());
    }

    public function test_an_availability_must_end_after_it_starts(): void
    {
        $doctor = $this->doctorUser();

        $this->actingAs($doctor)
            ->post('/availabilities', [
                'day_of_week' => 2,
                'start_time' => '12:00',
                'end_time' => '08:00',
            ])
            ->assertSessionHasErrors('end_time');

        $this->assertSame(0, Availability::count());
    }
}