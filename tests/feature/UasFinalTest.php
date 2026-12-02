<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UasFinalTest extends TestCase
{
    use RefreshDatabase;

    private function course(array $overrides = []): Course
    {
        return Course::create(array_merge([
            'code' => 'UAS-001', 'name' => 'Laravel Lanjutan', 'description' => 'Materi Laravel.',
            'fee' => 300000, 'quota' => 20, 'start_date' => '2027-01-15', 'status' => 'open',
        ], $overrides));
    }

    public function test_public_registration_form_is_available_without_staff_login(): void
    {
        $this->course();
        $this->get(route('public.register'))->assertOk()->assertSee('Pendaftaran Kursus (Visitor)');
    }

    public function test_public_registration_validates_required_fields_and_email_on_server(): void
    {
        $this->from(route('public.register'))->post(route('public.store'), [
            'course_id' => '', 'name' => '', 'email' => 'bukan-email',
        ])->assertRedirect(route('public.register'))->assertSessionHasErrors(['course_id', 'name', 'email']);
        $this->assertDatabaseCount('participants', 0);
        $this->assertDatabaseCount('enrollments', 0);
    }

    public function test_public_registration_rejects_unknown_and_closed_courses(): void
    {
        $closed = $this->course(['status' => 'closed']);
        $payload = ['name' => 'Nina Peserta', 'email' => 'nina@example.test'];
        $this->post(route('public.store'), $payload + ['course_id' => 999])->assertSessionHasErrors('course_id');
        $this->post(route('public.store'), $payload + ['course_id' => $closed->id])
            ->assertRedirect(route('public.register'))->assertSessionHas('error');
        $this->assertDatabaseCount('enrollments', 0);
    }

    public function test_public_registration_saves_participant_and_enrollment_and_accepts_photo(): void
    {
        Storage::fake('public');
        $course = $this->course();
        $this->post(route('public.store'), [
            'course_id' => $course->id, 'name' => 'Nina Peserta', 'email' => 'nina@example.test',
            'phone' => '081234567890', 'photo' => UploadedFile::fake()->image('nina.png'),
        ])->assertRedirect(route('public.register'))->assertSessionHas('success');

        $this->assertDatabaseCount('participants', 1);
        $this->assertDatabaseHas('participants', ['email' => 'nina@example.test', 'phone' => '081234567890']);
        $this->assertDatabaseHas('enrollments', ['participant_id' => Participant::first()->id, 'course_id' => $course->id]);
        Storage::disk('public')->assertExists(Participant::first()->photo);
    }

    public function test_public_registration_rejects_invalid_photo_type(): void
    {
        $course = $this->course();
        $this->post(route('public.store'), [
            'course_id' => $course->id, 'name' => 'Nina Peserta', 'email' => 'nina@example.test',
            'photo' => UploadedFile::fake()->create('malware.exe', 5, 'application/x-msdownload'),
        ])->assertSessionHasErrors('photo');
        $this->assertDatabaseCount('participants', 0);
    }

    public function test_existing_email_reuses_participant_for_another_course(): void
    {
        $participant = Participant::create(['name' => 'Nina Lama', 'email' => 'nina@example.test']);
        $first = $this->course();
        $second = $this->course(['code' => 'UAS-002', 'name' => 'PHP Lanjutan']);
        Enrollment::create(['participant_id' => $participant->id, 'course_id' => $first->id]);

        $this->post(route('public.store'), [
            'course_id' => $second->id, 'name' => 'Nina Peserta', 'email' => 'nina@example.test',
        ])->assertSessionHas('success');

        $this->assertDatabaseCount('participants', 1);
        $this->assertDatabaseCount('enrollments', 2);
    }

    public function test_public_registration_prevents_duplicate_course_enrollment_for_existing_email(): void
    {
        $participant = Participant::create(['name' => 'Nina Peserta', 'email' => 'nina@example.test']);
        $course = $this->course();
        Enrollment::create(['participant_id' => $participant->id, 'course_id' => $course->id]);

        $this->post(route('public.store'), [
            'course_id' => $course->id, 'name' => 'Nina Peserta', 'email' => 'nina@example.test',
        ])->assertRedirect(route('public.register'))->assertSessionHas('error');
        $this->assertDatabaseCount('participants', 1);
        $this->assertDatabaseCount('enrollments', 1);
    }

    public function test_role_permissions_are_enforced_on_course_crud_routes(): void
    {
        $course = $this->course();
        $this->withSession(['login' => true, 'role' => 'operator'])
            ->get(route('courses.index'))->assertOk();
        $this->withSession(['login' => true, 'role' => 'operator'])
            ->delete(route('courses.destroy', $course))->assertForbidden();
        $this->assertDatabaseHas('courses', ['id' => $course->id]);

        $this->withSession(['login' => true, 'role' => 'admin'])
            ->delete(route('courses.destroy', $course))->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_staff_crud_requires_login_and_unrecognized_role_is_forbidden(): void
    {
        $this->get(route('courses.index'))->assertRedirect(route('login'));
        $this->withSession(['login' => true, 'role' => 'visitor'])->get(route('courses.index'))->assertForbidden();
    }

    public function test_login_stores_actual_role_from_database_and_logout_clears_session(): void
    {
        \Illuminate\Support\Facades\DB::table('users')->insert([
            'name' => 'Operator Test', 'email' => 'operator@example.test',
            'password' => Hash::make('secret123'), 'role' => 'operator',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->post(route('login.proses'), ['email' => 'operator@example.test', 'password' => 'secret123'])
            ->assertRedirect(route('profil'))->assertSessionHas('role', 'operator');
        $this->post(route('logout'))->assertRedirect(route('login'))->assertSessionMissing('login');
    }
}
