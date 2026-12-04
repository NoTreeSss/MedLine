<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MedLineTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_are_accessible(): void
    {
        $this->get('/')->assertOk();
        $this->get('/services')->assertOk();
        $this->get('/doctors')->assertOk();
        $this->get('/reviews')->assertOk();
        $this->get('/contacts')->assertOk();
    }

    public function test_guest_is_redirected_from_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_role_based_access_to_admin_panel(): void
    {
        $patient = User::factory()->create(['role' => 'patient']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($patient)->get('/admin/appointments')->assertForbidden();
        $this->actingAs($admin)->get('/admin/appointments')->assertOk();
        $this->actingAs($admin)->get('/admin/services')->assertOk();
        $this->actingAs($admin)->get('/admin/doctors')->assertOk();
        $this->actingAs($admin)->get('/admin/reviews')->assertOk();
    }

    public function test_patient_can_book_and_cancel_appointment(): void
    {
        $patient = User::factory()->create(['role' => 'patient']);
        $service = Service::create([
            'title' => 'Первичный приём терапевта',
            'category' => 'Терапия',
            'price' => 1800,
            'duration_minutes' => 30,
            'is_active' => true,
        ]);
        $doctor = Doctor::create([
            'full_name' => 'Смирнова Елена Викторовна',
            'specialty' => 'Терапевт',
            'experience_years' => 10,
            'is_active' => true,
        ]);
        $doctor->services()->attach($service->id);

        $date = now()->addDays(3)->toDateString();

        Livewire::actingAs($patient)
            ->test('pages::dashboard')
            ->set('service_id', $service->id)
            ->set('doctor_id', $doctor->id)
            ->set('appointment_date', $date)
            ->set('appointment_time', '10:00')
            ->set('patient_name', $patient->name)
            ->set('patient_phone', '+7 (900) 555-35-35')
            ->call('bookAppointment')
            ->assertHasNoErrors();

        $appointment = Appointment::first();
        $this->assertNotNull($appointment);
        $this->assertEquals('pending', $appointment->status);

        Livewire::actingAs($patient)
            ->test('pages::dashboard')
            ->call('cancelAppointment', $appointment->id);

        $this->assertEquals('cancelled', $appointment->fresh()->status);
    }

    public function test_patient_can_submit_review(): void
    {
        $patient = User::factory()->create(['role' => 'patient']);

        Livewire::actingAs($patient)
            ->test('pages::reviews')
            ->set('rating', 5)
            ->set('text', 'Отличная клиника, вежливый персонал и быстрый приём!')
            ->call('submitReview')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('reviews', [
            'user_id' => $patient->id,
            'rating' => 5,
        ]);
    }
}
