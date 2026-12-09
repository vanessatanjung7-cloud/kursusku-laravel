<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Services\ActivityLogger;
use App\Services\ReportQueries;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ParticipantController extends Controller
{
    public function index(Request $request): View
    {
        $participants = app(ReportQueries::class)->participants($request)
            ->withCount('enrollments')
            ->paginate(15)
            ->withQueryString();

        return view('participants.index', [
            'participants' => $participants,
            'filters' => $request->only(['q', 'date_from', 'date_to']),
        ]);
    }

    public function create(): View
    {
        return view('participants.create');
    }

    public function store(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $data = $this->validatedData($request);
        $photo = $request->file('photo');
        unset($data['photo']);
        $photoPath = $photo?->store('participants', 'public');
        $participant = Participant::create($data + ['photo' => $photoPath]);
        $logger->record('CREATE', 'Participant', $participant, "Menambahkan Participant {$participant->name}");

        return to_route('participants.edit', $participant)->with('success', 'Participant berhasil ditambahkan.');
    }

    public function show(Participant $participant): View
    {
        $participant->load(['enrollments.course']);

        return view('participants.show', compact('participant'));
    }

    public function edit(Participant $participant): View
    {
        return view('participants.edit', compact('participant'));
    }

    public function update(Request $request, Participant $participant, ActivityLogger $logger): RedirectResponse
    {
        $data = $this->validatedData($request, $participant);
        unset($data['photo']);
        $oldPhoto = $participant->photo;
        $newPhoto = $request->file('photo')?->store('participants', 'public');

        if ($newPhoto) {
            $data['photo'] = $newPhoto;
        }

        $participant->update($data);
        if ($newPhoto && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }
        $logger->record('UPDATE', 'Participant', $participant, "Mengubah Participant {$participant->name}");

        return to_route('participants.edit', $participant)->with('success', 'Participant berhasil diperbarui.');
    }

    public function destroy(Participant $participant, ActivityLogger $logger): RedirectResponse
    {
        foreach ($participant->enrollments()->with('course')->get() as $enrollment) {
            $logger->record('DELETE', 'Enrollment', $enrollment, "Menghapus enrollment Participant {$participant->name} dari Course {$enrollment->course->name} karena Participant dihapus");
        }

        $name = $participant->name;
        $photo = $participant->photo;
        $participant->delete();
        if ($photo) {
            Storage::disk('public')->delete($photo);
        }
        $logger->record('DELETE', 'Participant', $participant, "Menghapus Participant {$name}");

        return to_route('participants.index')->with('success', 'Participant berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Participant $participant = null): array
    {
        return Validator::make($request->all(), [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:120', Rule::unique('participants', 'email')->ignore($participant)],
            'phone' => ['nullable', 'string', 'max:20'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ])->validate();
    }
}
