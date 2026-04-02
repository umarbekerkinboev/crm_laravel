<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Group;
use App\Models\TimetableEntry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TimetableEntryController extends Controller
{
    public function index(): View
    {
        $timetableEntries = TimetableEntry::query()
            ->with(['course', 'group'])
            ->orderBy('entry_date')
            ->orderBy('start_time')
            ->paginate(10);

        return view('timetable_entries.index', compact('timetableEntries'));
    }

    public function create(): View
    {
        return view('timetable_entries.create', [
            'timetableEntry' => new TimetableEntry([
                'day_of_week' => 'monday',
                'is_online' => false,
            ]),
            'courses' => Course::query()->orderBy('name')->get(),
            'groups' => Group::query()->with('course')->orderBy('name')->get(),
            'daysOfWeek' => $this->daysOfWeek(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $timetableEntry = TimetableEntry::create($this->validatedData($request));

        return redirect()
            ->route('timetable_entries.show', $timetableEntry)
            ->with('status', 'Timetable entry created successfully.');
    }

    public function show(TimetableEntry $timetableEntry): View
    {
        $timetableEntry->load(['course', 'group']);

        return view('timetable_entries.show', compact('timetableEntry'));
    }

    public function edit(TimetableEntry $timetableEntry): View
    {
        return view('timetable_entries.edit', [
            'timetableEntry' => $timetableEntry,
            'courses' => Course::query()->orderBy('name')->get(),
            'groups' => Group::query()->with('course')->orderBy('name')->get(),
            'daysOfWeek' => $this->daysOfWeek(),
        ]);
    }

    public function update(Request $request, TimetableEntry $timetableEntry): RedirectResponse
    {
        $timetableEntry->update($this->validatedData($request));

        return redirect()
            ->route('timetable_entries.show', $timetableEntry)
            ->with('status', 'Timetable entry updated successfully.');
    }

    public function destroy(TimetableEntry $timetableEntry): RedirectResponse
    {
        $timetableEntry->delete();

        return redirect()
            ->route('timetable_entries.index')
            ->with('status', 'Timetable entry deleted successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'course_id' => ['required', 'integer', Rule::exists('courses', 'id')],
            'group_id' => ['required', 'integer', Rule::exists('groups', 'id')],
            'day_of_week' => ['required', 'string', Rule::in($this->daysOfWeek())],
            'entry_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'room' => ['nullable', 'string', 'max:255'],
            'is_online' => ['nullable', 'boolean'],
        ]) + [
            'is_online' => $request->boolean('is_online'),
        ];
    }

    /**
     * @return array<int, string>
     */
    private function daysOfWeek(): array
    {
        return ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
    }
}
