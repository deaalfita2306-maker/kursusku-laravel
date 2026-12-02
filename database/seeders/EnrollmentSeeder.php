<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    public function run(): void
    {
        $openCourses = Course::where('status', 'open')
            ->orderBy('code')
            ->get()
            ->keyBy('code');

        $participants = Participant::orderBy('id')->get();

        if ($openCourses->isEmpty() || $participants->isEmpty()) {
            return;
        }

        $courseCodes = $openCourses->keys()->values();
        $statuses = ['registered', 'confirmed'];
        $created = 0;

        foreach ($participants as $pIndex => $participant) {
            // Daftarkan tiap peserta ke 1-2 kursus berstatus open yang berbeda (total > 20 enrollment)
            $offsets = ($pIndex < 7) ? [0, 1] : [0];

            foreach ($offsets as $offset) {
                $code = $courseCodes[($pIndex + $offset) % $courseCodes->count()];
                $course = $openCourses->get($code);

                if (!$course || $course->status !== 'open') {
                    continue;
                }

                $alreadyEnrolled = Enrollment::where('participant_id', $participant->id)
                    ->where('course_id', $course->id)
                    ->exists();

                if ($alreadyEnrolled) {
                    continue;
                }

                $currentEnrolled = Enrollment::where('course_id', $course->id)->count();
                if ($currentEnrolled >= $course->quota) {
                    continue;
                }

                Enrollment::create([
                    'participant_id' => $participant->id,
                    'course_id' => $course->id,
                    'status' => $statuses[($pIndex + $offset) % count($statuses)],
                ]);
                $created++;
            }
        }
    }
}
