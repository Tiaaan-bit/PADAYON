<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Therapists;
use App\Models\TherapistWeeklyAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminTherapistWeeklyAssignmentController extends Controller
{
    public function index(Request $request)
    {
        $year = (int) $request->query('year', now('Asia/Manila')->year);
        $month = (int) $request->query('month', now('Asia/Manila')->month);

        abort_if($year < 2020 || $year > 2100, 404);
        abort_if($month < 1 || $month > 12, 404);

        $therapists = Therapists::query()->orderBy('name')->get();

        $assignments = TherapistWeeklyAssignment::query()->where('year', $year)->where('month', $month)->get()->groupBy('week_number')->map(fn($items) => $items->pluck('therapist_id')->map(fn($id) => (string) $id)->all())->all();

        $weeks = [];

        $daysInMonth = now('Asia/Manila')->setDate($year, $month, 1)->daysInMonth;

        for ($week = 1; $week <= 5; $week++) {
            $startDay = ($week - 1) * 7 + 1;

            if ($startDay > $daysInMonth) {
                continue;
            }

            $endDay = min($week * 7, $daysInMonth);

            $weeks[$week] = [
                'start' => $startDay,
                'end' => $endDay,
                'therapist_ids' => $assignments[$week] ?? [],
            ];
        }

        return view('admin.therapist-weekly-assignments.index', compact('therapists', 'weeks', 'year', 'month'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'year' => ['required', 'integer', 'min:2020', 'max:2100'],
            'month' => ['required', 'integer', 'between:1,12'],

            'assignments' => ['nullable', 'array'],
            'assignments.*' => ['nullable', 'array'],

            'assignments.*.*' => [
                'required',
                'integer',
                'exists:therapists,id',
            ],
        ]);

        $year = (int) $validated['year'];
        $month = (int) $validated['month'];

        $daysInMonth = now('Asia/Manila')->setDate($year, $month, 1)->daysInMonth;

        $assignments = $validated['assignments'] ?? [];

        foreach ($assignments as $week => $therapistIds) {
            if (!in_array((int) $week, [1, 2, 3, 4, 5], true)) {
                throw ValidationException::withMessages([
                    'assignments' => 'Invalid week number.',
                ]);
            }

            $startDay = ((int) $week - 1) * 7 + 1;

            if ($startDay > $daysInMonth) {
                throw ValidationException::withMessages([
                    'assignments' => 'The selected week does not exist in this month.',
                ]);
            }

            if (count($therapistIds ?? []) !== count(array_unique($therapistIds ?? []))) {
                throw ValidationException::withMessages([
                    'assignments' => 'A therapist cannot be assigned more than once in the same week.',
                ]);
            }
        }

        DB::transaction(function () use ($year, $month, $assignments) {
            TherapistWeeklyAssignment::query()->where('year', $year)->where('month', $month)->delete();

            foreach ($assignments as $week => $therapistIds) {
                foreach ($therapistIds ?? [] as $therapistId) {
                    TherapistWeeklyAssignment::create([
                        'therapist_id' => $therapistId,
                        'year' => $year,
                        'month' => $month,
                        'week_number' => $week,
                    ]);
                }
            }
        });

        return redirect()
            ->route('admin.therapist-weekly-assignments.index', [
                'year' => $year,
                'month' => $month,
            ])
            ->with('success', 'Therapist weekly assignments updated successfully.');
    }
}
