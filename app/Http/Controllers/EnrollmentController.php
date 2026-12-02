<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
use Illuminate\Http\Request;
=======
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
>>>>>>> 2583089 (uas-pertemuan-15)

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
<<<<<<< HEAD
        if (!$request->session()->has('user')) {
            return redirect()->route('login');
=======
        $user = Auth::user();

        if ($user->isStaff()) {
            $enrollments = Enrollment::with(['participant', 'course'])->latest()->get();
        } else {
            $participant = Participant::where('email', $user->email)->first();
            $enrollments = $participant
                ? Enrollment::with(['participant', 'course'])
                    ->where('participant_id', $participant->id)
                    ->latest()
                    ->get()
                : collect();
>>>>>>> 2583089 (uas-pertemuan-15)
        }

        $dates = ['24 Nov 2026','23 Nov 2026','22 Nov 2026','21 Nov 2026','20 Nov 2026','19 Nov 2026','18 Nov 2026'];
        $enrollments = [];

<<<<<<< HEAD
        for ($i = 1; $i <= 7; $i++) {
            $enrollments[] = [
                'course' => "Course {$i}",
                'detail' => "Mahasiswa {$i} enrolled pada {$dates[$i - 1]}",
                'status' => 'Aktif',
            ];
        }

        return view('enrollment', compact('enrollments'));
    }
}
=======
    public function create()
    {
        $participants = Participant::orderBy('name')->get();
        $courses = Course::where('status', 'open')->orderBy('name')->get();

        return view('enrollments.create', compact('participants', 'courses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'participant_id' => ['required', 'exists:participants,id'],
            'course_id' => [
                'required',
                'exists:courses,id',
                Rule::unique('enrollments')->where(
                    fn ($query) => $query->where('participant_id', $request->participant_id)
                ),
            ],
        ], [
            'course_id.unique' => 'Participant ini sudah terdaftar pada course tersebut.',
        ]);

        $course = Course::findOrFail($data['course_id']);
        if ($course->status !== 'open') {
            return back()->withErrors(['course_id' => 'Kursus yang dipilih tidak berstatus Open.'])->withInput();
        }

        if ($course->available_quota <= 0) {
            return back()->withErrors(['course_id' => 'Kuota kursus yang dipilih sudah penuh.'])->withInput();
        }

        DB::transaction(function () use ($data) {
            Enrollment::create([
                'participant_id' => $data['participant_id'],
                'course_id' => $data['course_id'],
                'status' => 'registered',
            ]);
        });

        return redirect()->route('enrollments.index')
            ->with('success', 'Enrollment berhasil disimpan.');
    }

    public function enrollSelf(Course $course)
    {
        if ($course->status !== 'open') {
            return back()->with('error', 'Pendaftaran kursus ini sedang tidak dibuka.');
        }

        if ($course->available_quota <= 0) {
            return back()->with('error', 'Maaf, kuota kursus ini sudah penuh.');
        }

        $user = Auth::user();

        $alreadyEnrolled = false;
        DB::transaction(function () use ($user, $course, &$alreadyEnrolled) {
            $participant = Participant::firstOrCreate(
                ['email' => $user->email],
                [
                    'name' => $user->name,
                    'phone' => $user->phone,
                ]
            );

            $exists = Enrollment::where('participant_id', $participant->id)
                ->where('course_id', $course->id)
                ->exists();

            if ($exists) {
                $alreadyEnrolled = true;
                return;
            }

            Enrollment::create([
                'participant_id' => $participant->id,
                'course_id' => $course->id,
                'status' => 'registered',
            ]);
        });

        if ($alreadyEnrolled) {
            return back()->with('error', 'Anda sudah terdaftar pada kursus ini.');
        }

        return redirect()->route('courses.show', $course)
            ->with('success', 'Pendaftaran kursus "' . $course->name . '" berhasil!');
    }

    public function pendaftaran()
    {
        $courses = Course::where('status', 'open')->orderBy('name')->get();

        return view('enrollments.pendaftaran', compact('courses'));
    }

    public function registerPublic(Request $request)
    {
        $validated = $request->validate([
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['required', 'string', 'min:8', 'max:20'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'course_id.required' => 'Pilihan kursus wajib dipilih.',
            'course_id.exists' => 'Kursus yang dipilih tidak valid.',
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 3 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.min' => 'Nomor HP minimal 8 digit.',
            'photo.image' => 'File foto harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        $course = Course::findOrFail($validated['course_id']);
        if ($course->status !== 'open') {
            return back()
                ->withErrors(['course_id' => 'Kursus yang dipilih sedang tidak membuka pendaftaran.'])
                ->withInput();
        }

        if ($course->available_quota <= 0) {
            return back()
                ->withErrors(['course_id' => 'Maaf, kuota kursi untuk kursus ini sudah penuh.'])
                ->withInput();
        }

        $uploadedPhotoPath = null;
        if ($request->hasFile('photo')) {
            $uploadedPhotoPath = $request->file('photo')->store('participants', 'public');
        }

        $oldPhotoToDelete = null;

        try {
            $duplicateError = DB::transaction(function () use ($validated, $course, $uploadedPhotoPath, &$oldPhotoToDelete) {
                $participant = Participant::where('email', $validated['email'])->first();

                if ($participant) {
                    $alreadyEnrolled = Enrollment::where('participant_id', $participant->id)
                        ->where('course_id', $course->id)
                        ->exists();

                    if ($alreadyEnrolled) {
                        return 'Email Anda sudah terdaftar pada kursus yang sama.';
                    }

                    $updates = [];
                    if (empty($participant->phone) && !empty($validated['phone'])) {
                        $updates['phone'] = $validated['phone'];
                    }
                    if ($uploadedPhotoPath) {
                        $oldPhotoToDelete = $participant->photo;
                        $updates['photo'] = $uploadedPhotoPath;
                    }
                    if (!empty($updates)) {
                        $participant->update($updates);
                    }
                } else {
                    $participant = Participant::create([
                        'name' => $validated['name'],
                        'email' => $validated['email'],
                        'phone' => $validated['phone'],
                        'photo' => $uploadedPhotoPath,
                    ]);
                }

                Enrollment::create([
                    'participant_id' => $participant->id,
                    'course_id' => $course->id,
                    'status' => 'registered',
                ]);

                return null;
            });
        } catch (QueryException $e) {
            if ($uploadedPhotoPath && Storage::disk('public')->exists($uploadedPhotoPath)) {
                Storage::disk('public')->delete($uploadedPhotoPath);
            }

            return back()
                ->withErrors(['course_id' => 'Anda sudah terdaftar pada kursus ini.'])
                ->withInput();
        }

        if ($duplicateError !== null) {
            if ($uploadedPhotoPath && Storage::disk('public')->exists($uploadedPhotoPath)) {
                Storage::disk('public')->delete($uploadedPhotoPath);
            }

            return back()
                ->withErrors(['email' => $duplicateError])
                ->withInput();
        }

        if ($oldPhotoToDelete && Storage::disk('public')->exists($oldPhotoToDelete)) {
            Storage::disk('public')->delete($oldPhotoToDelete);
        }

        return redirect()->route('pendaftaran')
            ->with('success', 'Registrasi berhasil! Anda telah terdaftar pada kursus "' . $course->name . '".');
    }

    public function preview(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:120'],
            'course_id' => ['required', 'exists:courses,id'],
        ]);

        $course = Course::findOrFail($validated['course_id']);

        return redirect()->route('pendaftaran')
            ->with('success', 'Pratinjau pendaftaran untuk ' . $validated['name'] . ' pada kursus ' . $course->name . ' berhasil divalidasi.');
    }
}
>>>>>>> 2583089 (uas-pertemuan-15)
