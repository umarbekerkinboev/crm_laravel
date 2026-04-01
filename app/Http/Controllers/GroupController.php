<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Group;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GroupController extends Controller
{
    public function index(): View
    {
        $groups = Group::query()
            ->with(['course', 'students'])
            ->orderBy('name')
            ->paginate(10);

        return view('groups.index', compact('groups'));
    }

    public function create(): View
    {
        return view('groups.create', [
            'group' => new Group([
                'capacity' => 20,
                'is_active' => true,
            ]),
            'courses' => Course::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $group = Group::create($this->validatedData($request));

        return redirect()
            ->route('groups.show', $group)
            ->with('status', 'Group created successfully.');
    }

    public function show(Group $group): View
    {
        $group->load(['course', 'students']);

        return view('groups.show', compact('group'));
    }

    public function edit(Group $group): View
    {
        return view('groups.edit', [
            'group' => $group,
            'courses' => Course::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Group $group): RedirectResponse
    {
        $group->update($this->validatedData($request, $group));

        return redirect()
            ->route('groups.show', $group)
            ->with('status', 'Group updated successfully.');
    }

    public function destroy(Group $group): RedirectResponse
    {
        $group->delete();

        return redirect()
            ->route('groups.index')
            ->with('status', 'Group deleted successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?Group $group = null): array
    {
        return $request->validate([
            'course_id' => ['required', 'integer', Rule::exists('courses', 'id')],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', Rule::unique('groups', 'code')->ignore($group?->id)],
            'capacity' => ['required', 'integer', 'min:0'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_active' => ['nullable', 'boolean'],
        ]) + [
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
