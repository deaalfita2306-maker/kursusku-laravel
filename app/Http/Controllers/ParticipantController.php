<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
use Illuminate\Http\Request;
=======
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
>>>>>>> 2583089 (uas-pertemuan-15)

class ParticipantController extends Controller
{
    public function index(Request $request)
    {
<<<<<<< HEAD
        if (!$request->session()->has('user')) {
            return redirect()->route('login');
        }

        $letters = ['A','B','C','D','E','F','G','H','I','J'];
        $participants = [];

        for ($i = 1; $i <= 10; $i++) {
            $participants[] = [
                'no'     => $i,
                'initial'=> $letters[$i - 1],
                'name'   => "Mahasiswa {$i}",
                'email'  => "mahasiswa{$i}@kurusku.test",
                'role'   => 'Mahasiswa',
                'status' => 'Aktif',
            ];
        }

        return view('participant', compact('participants'));
    }
}
=======
        Gate::authorize('viewAny', Participant::class);

        $search = trim((string) ($request->query('q') ?? $request->query('search') ?? ''));

        $query = Participant::withCount('enrollments');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $participants = $query->orderBy('id', 'desc')->paginate(10)->withQueryString();

        return view('participants.index', compact('participants', 'search'));
    }

    public function create()
    {
        Gate::authorize('create', Participant::class);

        return view('participants.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Participant::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:120', 'unique:participants,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama participant wajib diisi.',
            'email.required' => 'Email participant wajib diisi.',
            'email.unique' => 'Email participant sudah terdaftar.',
            'photo.image' => 'File foto harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('participants', 'public');
        }

        Participant::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'photo' => $photoPath,
        ]);

        return redirect()->route('participants.index')
            ->with('success', 'Participant berhasil ditambahkan.');
    }

    public function edit(Participant $participant)
    {
        Gate::authorize('update', $participant);

        return view('participants.edit', compact('participant'));
    }

    public function update(Request $request, Participant $participant)
    {
        Gate::authorize('update', $participant);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:120',
                Rule::unique('participants', 'email')->ignore($participant->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $oldPhoto = $participant->photo;
        $newPhoto = null;

        if ($request->hasFile('photo')) {
            $newPhoto = $request->file('photo')->store('participants', 'public');
        }

        $participant->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'photo' => $newPhoto ?? $oldPhoto,
        ]);

        if ($newPhoto && $oldPhoto && Storage::disk('public')->exists($oldPhoto)) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()->route('participants.index')
            ->with('success', 'Data participant berhasil diperbarui.');
    }

    public function destroy(Participant $participant)
    {
        Gate::authorize('delete', $participant);

        $hasEnrollments = Enrollment::where('participant_id', $participant->id)->exists();
        if ($hasEnrollments) {
            return redirect()->route('participants.index')
                ->with('error', 'Participant tidak dapat dihapus karena masih memiliki data enrollment terkait.');
        }

        $photo = $participant->photo;
        $participant->delete();

        if ($photo && Storage::disk('public')->exists($photo)) {
            Storage::disk('public')->delete($photo);
        }

        return redirect()->route('participants.index')
            ->with('success', 'Participant berhasil dihapus.');
    }
}
>>>>>>> 2583089 (uas-pertemuan-15)
