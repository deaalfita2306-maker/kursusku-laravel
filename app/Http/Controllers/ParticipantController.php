<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreParticipantRequest;
use App\Http\Requests\UpdateParticipantRequest;
use App\Models\ActivityLog;
use App\Models\Participant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ParticipantController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Participant::class);

        $q = trim((string) $request->query('q', ''));
        $query = Participant::query()->withCount('enrollments');

        if ($q !== '') {
            $query->where(function ($subQuery) use ($q) {
                $subQuery->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%");
            });
        }

        $participants = $query->latest()->paginate(10)->withQueryString();

        return view('participants.index', compact('participants', 'q'));
    }

    public function create(): View
    {
        Gate::authorize('create', Participant::class);

        return view('participants.create');
    }

    public function store(StoreParticipantRequest $request): RedirectResponse
    {
        Gate::authorize('create', Participant::class);

        $validated = $request->validated();
        $photoPath = null;

        try {
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('participants', 'public');
            }

            $participant = DB::transaction(function () use ($validated, $photoPath) {
                return Participant::create([
                    'name' => trim($validated['name']),
                    'email' => $validated['email'],
                    'phone' => $validated['phone'] ?? null,
                    'photo' => $photoPath,
                ]);
            });

            ActivityLog::record('CREATE', 'Participant', $participant->id, "Menambahkan participant {$participant->name}");
        } catch (\Throwable $e) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $e;
        }

        return to_route('participants.index')
            ->with('success', 'Data participant berhasil ditambahkan.');
    }

    public function show(Participant $participant): View
    {
        Gate::authorize('view', $participant);

        $participant->load(['enrollments.course']);

        return view('participants.show', compact('participant'));
    }

    public function edit(Participant $participant): View
    {
        Gate::authorize('update', $participant);

        return view('participants.edit', compact('participant'));
    }

    public function update(UpdateParticipantRequest $request, Participant $participant): RedirectResponse
    {
        Gate::authorize('update', $participant);

        $validated = $request->validated();
        $oldPhoto = $participant->photo;
        $newPhotoPath = null;

        try {
            if ($request->hasFile('photo')) {
                $newPhotoPath = $request->file('photo')->store('participants', 'public');
            }

            DB::transaction(function () use ($participant, $validated, $newPhotoPath) {
                $participant->update([
                    'name' => trim($validated['name']),
                    'email' => $validated['email'],
                    'phone' => $validated['phone'] ?? null,
                    'photo' => $newPhotoPath ?? $participant->photo,
                ]);
            });

            ActivityLog::record('UPDATE', 'Participant', $participant->id, "Memperbarui participant {$participant->name}");

            if ($newPhotoPath && $oldPhoto && $oldPhoto !== $newPhotoPath) {
                Storage::disk('public')->delete($oldPhoto);
            }
        } catch (\Throwable $e) {
            if ($newPhotoPath) {
                Storage::disk('public')->delete($newPhotoPath);
            }

            throw $e;
        }

        return to_route('participants.show', $participant)
            ->with('success', 'Data participant berhasil diperbarui.');
    }

    public function destroy(Participant $participant): RedirectResponse
    {
        Gate::authorize('delete', $participant);

        if ($participant->enrollments()->exists()) {
            return to_route('participants.index')
                ->with('error', 'Participant tidak dapat dihapus karena masih memiliki riwayat enrollment.');
        }

        $participantId = $participant->id;
        $participantName = $participant->name;
        $photo = $participant->photo;
        $participant->delete();

        ActivityLog::record('DELETE', 'Participant', $participantId, "Menghapus participant {$participantName}");

        if ($photo) {
            Storage::disk('public')->delete($photo);
        }

        return to_route('participants.index')
            ->with('success', 'Data participant berhasil dihapus.');
    }
}
