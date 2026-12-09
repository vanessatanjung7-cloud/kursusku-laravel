<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Uas16AuditExportAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withSession(['login' => true, 'username' => 'Admin Utama', 'role' => 'admin']);
    }

    private function course(array $overrides = []): Course
    {
        return Course::create(array_merge([
            'code' => 'AUD-001', 'name' => 'Laravel Audit', 'description' => 'Deskripsi kursus audit',
            'fee' => 500000, 'quota' => 20, 'start_date' => '2027-01-15', 'status' => 'open',
        ], $overrides));
    }

    private function participant(array $overrides = []): Participant
    {
        return Participant::create(array_merge([
            'name' => 'Peserta Audit', 'email' => 'peserta.audit@example.test', 'phone' => '0812345678',
        ], $overrides));
    }

    private function staff(string $role = 'admin', string $name = 'Admin Utama'): void
    {
        $this->withSession(['login' => true, 'username' => $name, 'role' => $role]);
    }

    public function test_admin_course_create_writes_one_audit_log_with_ip_and_description(): void
    {
        $this->post(route('courses.store'), [
            'code' => 'AUD-101', 'name' => 'Laravel Audit Baru', 'description' => 'Keterangan',
            'fee' => 250000, 'quota' => 12, 'start_date' => '2027-02-01', 'status' => 'open',
        ])->assertRedirect(route('courses.index'));

        $course = Course::where('code', 'AUD-101')->firstOrFail();
        $this->assertDatabaseHas('activity_logs', [
            'user_name' => 'Admin Utama', 'role' => 'admin', 'action' => 'CREATE',
            'module' => 'Course', 'record_id' => $course->id, 'ip_address' => '127.0.0.1',
        ]);
        $this->assertDatabaseCount('activity_logs', 1);
    }

    public function test_admin_course_update_writes_one_audit_log(): void
    {
        $course = $this->course();
        $this->put(route('courses.update', $course), [
            'code' => $course->code, 'name' => 'Laravel Audit Diperbarui', 'description' => $course->description,
            'fee' => $course->fee, 'quota' => $course->quota, 'start_date' => $course->start_date->toDateString(), 'status' => $course->status,
        ])->assertRedirect(route('courses.show', $course));

        $this->assertDatabaseHas('activity_logs', [
            'user_name' => 'Admin Utama', 'role' => 'admin', 'action' => 'UPDATE',
            'module' => 'Course', 'record_id' => $course->id,
        ]);
        $this->assertDatabaseCount('activity_logs', 1);
    }

    public function test_admin_participant_update_and_delete_are_logged(): void
    {
        $participant = $this->participant();
        $this->put(route('participants.update', $participant), [
            'name' => 'Peserta Diubah', 'email' => $participant->email, 'phone' => '0899999999',
        ])->assertRedirect(route('participants.edit', $participant));

        $this->assertDatabaseHas('activity_logs', [
            'user_name' => 'Admin Utama', 'role' => 'admin', 'action' => 'UPDATE',
            'module' => 'Participant', 'record_id' => $participant->id,
        ]);

        $this->delete(route('participants.destroy', $participant))->assertRedirect(route('participants.index'));
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'DELETE', 'module' => 'Participant', 'record_id' => $participant->id,
        ]);
        $this->assertDatabaseCount('activity_logs', 2);
    }

    public function test_admin_participant_create_writes_create_log_and_prevents_duplicate_email(): void
    {
        $this->post(route('participants.store'), [
            'name' => 'Peserta Baru', 'email' => 'baru@example.test', 'phone' => '0811111111',
        ])->assertRedirect();

        $participant = Participant::where('email', 'baru@example.test')->firstOrFail();
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'CREATE', 'module' => 'Participant', 'record_id' => $participant->id, 'role' => 'admin',
        ]);
        $this->from(route('participants.create'))->post(route('participants.store'), [
            'name' => 'Duplikat', 'email' => 'baru@example.test',
        ])->assertSessionHasErrors('email');
        $this->assertDatabaseCount('activity_logs', 1);
    }

    public function test_operator_identity_and_role_are_saved_for_course_activity(): void
    {
        $this->staff('operator', 'Operator Sari');
        $this->post(route('courses.store'), [
            'code' => 'AUD-102', 'name' => 'Kursus Operator', 'description' => null,
            'fee' => 100000, 'quota' => 5, 'start_date' => '2027-03-01', 'status' => 'draft',
        ])->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('activity_logs', [
            'user_name' => 'Operator Sari', 'role' => 'operator', 'action' => 'CREATE', 'module' => 'Course',
        ]);
    }

    public function test_enrollment_create_update_delete_each_write_exactly_one_log(): void
    {
        $participant = $this->participant();
        $course = $this->course();
        $secondCourse = $this->course(['code' => 'AUD-002', 'name' => 'Course Kedua']);

        $this->post(route('enrollments.store'), ['participant_id' => $participant->id, 'course_id' => $course->id])
            ->assertRedirect(route('enrollments.index'));
        $enrollment = Enrollment::firstOrFail();
        $this->put(route('enrollments.update', $enrollment), [
            'participant_id' => $participant->id, 'course_id' => $secondCourse->id, 'status' => 'completed',
        ])->assertRedirect(route('enrollments.show', $enrollment));
        $this->delete(route('enrollments.destroy', $enrollment))->assertRedirect(route('enrollments.index'));

        $this->assertDatabaseCount('activity_logs', 3);
        $this->assertDatabaseHas('activity_logs', ['action' => 'CREATE', 'module' => 'Enrollment', 'record_id' => $enrollment->id]);
        $this->assertDatabaseHas('activity_logs', ['action' => 'UPDATE', 'module' => 'Enrollment', 'record_id' => $enrollment->id]);
        $this->assertDatabaseHas('activity_logs', ['action' => 'DELETE', 'module' => 'Enrollment', 'record_id' => $enrollment->id]);
    }

    public function test_cascading_course_delete_also_logs_affected_enrollment(): void
    {
        $participant = $this->participant();
        $course = $this->course();
        $enrollment = Enrollment::create(['participant_id' => $participant->id, 'course_id' => $course->id]);

        $this->delete(route('courses.destroy', $course))->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('activity_logs', ['action' => 'DELETE', 'module' => 'Enrollment', 'record_id' => $enrollment->id]);
        $this->assertDatabaseHas('activity_logs', ['action' => 'DELETE', 'module' => 'Course', 'record_id' => $course->id]);
        $this->assertDatabaseCount('activity_logs', 2);
    }

    public function test_audit_log_filters_action_module_user_and_date_and_reset_returns_all(): void
    {
        ActivityLog::create(['user_name' => 'Admin Utama', 'role' => 'admin', 'action' => 'CREATE', 'module' => 'Course', 'record_id' => 1, 'description' => 'Log kursus', 'ip_address' => '127.0.0.1']);
        ActivityLog::create(['user_name' => 'Operator Sari', 'role' => 'operator', 'action' => 'UPDATE', 'module' => 'Participant', 'record_id' => 2, 'description' => 'Log peserta', 'ip_address' => '127.0.0.1']);

        $this->get(route('admin.activity-logs.index', [
            'action' => 'UPDATE', 'module' => 'Participant', 'user' => 'Operator Sari',
            'date_from' => now()->toDateString(), 'date_to' => now()->toDateString(),
        ]))->assertOk()->assertSee('Log peserta')->assertDontSee('Log kursus');

        $this->get(route('admin.activity-logs.index'))->assertOk()->assertSee('Log peserta')->assertSee('Log kursus');
    }

    public function test_course_csv_and_pdf_exports_follow_active_search_and_status_filters(): void
    {
        $wanted = $this->course(['code' => 'EXP-001', 'name' => 'Export Laravel', 'status' => 'open']);
        $this->course(['code' => 'EXP-002', 'name' => 'Other Course', 'status' => 'closed']);
        $filters = ['q' => 'Export', 'status' => 'open'];

        $csv = $this->get(route('reports.courses.csv', $filters))->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('Export Laravel', $csv->streamedContent());
        $this->assertStringNotContainsString('Other Course', $csv->streamedContent());

        $pdf = $this->get(route('reports.courses.pdf', $filters))->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-1.4', $pdf->getContent());
        $this->assertStringContainsString('%%EOF', $pdf->getContent());
        $this->assertStringContainsString('Export Laravel', $pdf->getContent());
        $this->assertStringNotContainsString('Other Course', $pdf->getContent());
        $this->assertNotNull($wanted->id);
    }

    public function test_participant_csv_and_pdf_exports_follow_active_search_filter(): void
    {
        $this->participant(['name' => 'Export Participant', 'email' => 'export@example.test']);
        $this->participant(['name' => 'Other Participant', 'email' => 'other@example.test']);
        $filters = ['q' => 'Export Participant'];

        $csv = $this->get(route('reports.participants.csv', $filters))->assertOk();
        $this->assertStringContainsString('export@example.test', $csv->streamedContent());
        $this->assertStringNotContainsString('other@example.test', $csv->streamedContent());
        $pdf = $this->get(route('reports.participants.pdf', $filters))->assertOk();
        $this->assertStringStartsWith('%PDF-1.4', $pdf->getContent());
        $this->assertStringContainsString('Export Participant', $pdf->getContent());
        $this->assertStringNotContainsString('Other Participant', $pdf->getContent());
    }

    public function test_enrollment_csv_and_pdf_exports_follow_active_status_and_keyword_filters(): void
    {
        $participant = $this->participant(['name' => 'Target Peserta', 'email' => 'target@example.test']);
        $course = $this->course(['name' => 'Target Laravel']);
        Enrollment::create(['participant_id' => $participant->id, 'course_id' => $course->id, 'status' => 'completed']);
        $otherParticipant = $this->participant(['name' => 'Excluded Peserta', 'email' => 'excluded@example.test']);
        $otherCourse = $this->course(['code' => 'AUD-002', 'name' => 'Other Course']);
        Enrollment::create(['participant_id' => $otherParticipant->id, 'course_id' => $otherCourse->id, 'status' => 'registered']);
        $filters = ['q' => 'Target', 'status' => 'completed'];

        $csv = $this->get(route('reports.enrollments.csv', $filters))->assertOk();
        $this->assertStringContainsString('target@example.test', $csv->streamedContent());
        $this->assertStringNotContainsString('excluded@example.test', $csv->streamedContent());
        $pdf = $this->get(route('reports.enrollments.pdf', $filters))->assertOk();
        $this->assertStringStartsWith('%PDF-1.4', $pdf->getContent());
        $this->assertStringContainsString('Target Laravel', $pdf->getContent());
        $this->assertStringNotContainsString('Other Course', $pdf->getContent());
    }

    public function test_analytics_dashboard_uses_database_counts_and_displays_two_different_charts(): void
    {
        $participant = $this->participant();
        $course = $this->course();
        Enrollment::create(['participant_id' => $participant->id, 'course_id' => $course->id, 'status' => 'completed']);

        $this->get(route('admin.dashboard'))->assertOk()
            ->assertSee('Total Course')->assertSee('Total Participant')->assertSee('Enrollment bulan ini')
            ->assertSee('Enrollment per Course')->assertSee('Trend Enrollment')
            ->assertSee('aria-label="Grafik batang enrollment per Course"', false)
            ->assertSee('aria-label="Grafik garis trend enrollment enam bulan"', false)
            ->assertSee('Laravel Audit');
    }

    public function test_analytics_kpis_and_charts_change_when_database_data_changes(): void
    {
        $before = $this->get(route('admin.dashboard'))->assertOk()->getContent();
        $this->assertStringContainsString('<div class="text-secondary small">Total Course</div><div class="h2 mb-0">0</div>', $before);
        $participant = $this->participant();
        $course = $this->course();
        Enrollment::create(['participant_id' => $participant->id, 'course_id' => $course->id]);

        $afterCreate = $this->get(route('admin.dashboard'))->assertOk()->assertSee('Laravel Audit')->assertSee('Trend Enrollment')->getContent();
        $this->assertStringContainsString('<div class="text-secondary small">Total Course</div><div class="h2 mb-0">1</div>', $afterCreate);
        $this->assertStringContainsString('<div class="text-secondary small">Total Enrollment</div><div class="h2 mb-0">1</div>', $afterCreate);
        $course->delete();
        $afterDelete = $this->get(route('admin.dashboard'))->assertOk()->assertDontSee('Laravel Audit')->getContent();
        $this->assertStringContainsString('<div class="text-secondary small">Total Course</div><div class="h2 mb-0">0</div>', $afterDelete);
        $this->assertStringContainsString('<div class="text-secondary small">Total Enrollment</div><div class="h2 mb-0">0</div>', $afterDelete);
    }

    public function test_analytics_and_audit_pages_are_admin_only(): void
    {
        $this->staff('operator', 'Operator Sari');
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('admin.activity-logs.index'))->assertForbidden();
    }
}
