<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Services\ReportQueries;
use App\Services\SimplePdfReport;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportExportController extends Controller
{
    public function coursesCsv(Request $request, ReportQueries $queries): StreamedResponse
    {
        $rows = $queries->courses($request)->get();

        return $this->csv('courses', ['ID', 'Kode', 'Nama', 'Deskripsi', 'Biaya', 'Kuota', 'Tanggal mulai', 'Status'], $rows->map(fn (Course $course) => [
            $course->id, $course->code, $course->name, $course->description, $course->fee,
            $course->quota, $course->start_date->toDateString(), $course->status,
        ])->all());
    }

    public function participantsCsv(Request $request, ReportQueries $queries): StreamedResponse
    {
        $rows = $queries->participants($request)->get();

        return $this->csv('participants', ['ID', 'Nama', 'Email', 'Telepon', 'Foto', 'Dibuat'], $rows->map(fn (Participant $participant) => [
            $participant->id, $participant->name, $participant->email, $participant->phone,
            $participant->photo, $participant->created_at?->toDateTimeString(),
        ])->all());
    }

    public function enrollmentsCsv(Request $request, ReportQueries $queries): StreamedResponse
    {
        $rows = $queries->enrollments($request)->get();

        return $this->csv('enrollments', ['ID', 'Participant', 'Email', 'Kode Course', 'Course', 'Status', 'Dibuat'], $rows->map(fn (Enrollment $enrollment) => [
            $enrollment->id, $enrollment->participant->name, $enrollment->participant->email,
            $enrollment->course->code, $enrollment->course->name, $enrollment->status,
            $enrollment->created_at?->toDateTimeString(),
        ])->all());
    }

    public function coursesPdf(Request $request, ReportQueries $queries, SimplePdfReport $pdf)
    {
        $rows = $queries->courses($request)->get();
        $lines = ['Laporan Course KursusKu', 'Diekspor: '.now()->format('d-m-Y H:i'), ''];
        foreach ($rows as $row) {
            $lines[] = "#{$row->id} | {$row->code} | {$row->name} | {$row->status} | Rp ".number_format($row->fee, 0, ',', '.');
        }

        return $this->pdfResponse('courses', $pdf->make($lines));
    }

    public function participantsPdf(Request $request, ReportQueries $queries, SimplePdfReport $pdf)
    {
        $rows = $queries->participants($request)->get();
        $lines = ['Laporan Participant KursusKu', 'Diekspor: '.now()->format('d-m-Y H:i'), ''];
        foreach ($rows as $row) {
            $lines[] = "#{$row->id} | {$row->name} | {$row->email} | {$row->phone}";
        }

        return $this->pdfResponse('participants', $pdf->make($lines));
    }

    public function enrollmentsPdf(Request $request, ReportQueries $queries, SimplePdfReport $pdf)
    {
        $rows = $queries->enrollments($request)->get();
        $lines = ['Laporan Enrollment KursusKu', 'Diekspor: '.now()->format('d-m-Y H:i'), ''];
        foreach ($rows as $row) {
            $lines[] = "#{$row->id} | {$row->participant->name} | {$row->course->code} {$row->course->name} | {$row->status}";
        }

        return $this->pdfResponse('enrollments', $pdf->make($lines));
    }

    private function csv(string $name, array $header, array $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($header, $rows): void {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, $header);
            foreach ($rows as $row) {
                fputcsv($output, $row);
            }
            fclose($output);
        }, "kursusku-{$name}-".now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function pdfResponse(string $name, string $contents)
    {
        return response($contents, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="kursusku-'.$name.'-'.now()->format('Ymd-His').'.pdf"',
        ]);
    }
}
