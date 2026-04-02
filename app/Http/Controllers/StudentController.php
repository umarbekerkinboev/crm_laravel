<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Student;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Student::class);

        $students = Student::query()
            ->visibleTo($request->user())
            ->with('groups.course')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(10);

        return view('students.index', compact('students'));
    }

    
    public function create(Request $request): View
    {
        $this->authorize('create', Student::class);

        return view('students.create', [
            'student' => new Student([
                'is_active' => true,
                'contact_preference' => 'email',
                'city' => 'Budapest',
            ]),
            'users' => $this->availableUsers($request->user()),
            'cities' => $this->cities(),
            'contactPreferences' => $this->contactPreferences(),
            'groups' => $this->availableGroups(),
        ]);
    }

    
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Student::class);

        $validated = $this->validatedData($request);
        $validated['user_id'] = $this->resolveUserId($request);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['document_path'] = $request->file('document')?->store('student-documents', 'public');

        $student = Student::create($validated);
        $student->groups()->attach($this->groupSyncData($validated['group_ids'] ?? [], $validated['enrollment_date']));

        return redirect()
            ->route('students.show', $student)
            ->with('status', 'Student created successfully.');
    }

    
    public function show(Student $student): View
    {
        $this->authorize('view', $student);
        $student->load('groups.course');

        return view('students.show', compact('student'));
    }

    
    public function edit(Request $request, Student $student): View
    {
        $this->authorize('update', $student);

        return view('students.edit', [
            'student' => $student,
            'users' => $this->availableUsers($request->user(), $student),
            'cities' => $this->cities(),
            'contactPreferences' => $this->contactPreferences(),
            'groups' => $this->availableGroups(),
        ]);
    }

    
    public function update(Request $request, Student $student): RedirectResponse
    {
        $this->authorize('update', $student);

        $validated = $this->validatedData($request, $student);
        $validated['user_id'] = $this->resolveUserId($request, $student);
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('document')) {
            if ($student->document_path) {
                Storage::disk('public')->delete($student->document_path);
            }

            $validated['document_path'] = $request->file('document')->store('student-documents', 'public');
        }

        $student->update($validated);
        $student->groups()->sync($this->groupSyncData($validated['group_ids'] ?? [], $validated['enrollment_date']));

        return redirect()
            ->route('students.show', $student)
            ->with('status', 'Student updated successfully.');
    }

    
    public function destroy(Student $student): RedirectResponse
    {
        $this->authorize('delete', $student);

        if ($student->document_path) {
            Storage::disk('public')->delete($student->document_path);
        }

        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('status', 'Student deleted successfully.');
    }

    
    private function validatedData(Request $request, ?Student $student = null): array
    {
        $studentId = $student?->id;
        $userIdRules = ['nullable'];

        if ($request->user()->isAdmin()) {
            $userIdRules = [
                'required',
                'integer',
                Rule::exists('users', 'id'),
            ];
        }

        return $request->validate([
            'user_id' => $userIdRules,
            'student_number' => ['required', 'string', 'max:255', Rule::unique('students', 'student_number')->ignore($studentId)],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('students', 'email')->ignore($studentId)],
            'phone' => ['nullable', 'string', 'max:30'],
            'date_of_birth' => ['required', 'date'],
            'enrollment_date' => ['required', 'date'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', Rule::in($this->cities())],
            'guardian_name' => ['nullable', 'string', 'max:255'],
            'guardian_phone' => ['nullable', 'string', 'max:30'],
            'contact_preference' => ['required', 'string', Rule::in(array_keys($this->contactPreferences()))],
            'group_ids' => ['nullable', 'array'],
            'group_ids.*' => ['integer', Rule::exists('groups', 'id')],
            'notes' => ['nullable', 'string'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:2048'],
        ]);
    }

    
    private function resolveUserId(Request $request, ?Student $student = null): int
    {
        if ($request->user()->isAdmin()) {
            return (int) $request->integer('user_id');
        }

        return (int) ($student?->user_id ?? $request->user()->id);
    }

    
    private function availableUsers(User $user, ?Student $student = null)
    {
        if (! $user->isAdmin()) {
            return collect([$user]);
        }

        return User::query()
            ->orderBy('name')
            ->get();
    }

    
    private function availableGroups()
    {
        return Group::query()
            ->with('course')
            ->orderBy('name')
            ->get();
    }

    
    private function groupSyncData(array $groupIds, string $joinedOn): array
    {
        $syncData = [];

        foreach ($groupIds as $groupId) {
            $syncData[(int) $groupId] = [
                'joined_on' => $joinedOn,
            ];
        }

        return $syncData;
    }

    
    private function cities(): array
    {
        return ['Budapest', 'Debrecen', 'Szeged', 'Pecs', 'Gyor'];
    }

    
    private function contactPreferences(): array
    {
        return [
            'email' => 'Email',
            'phone' => 'Phone',
        ];
    }
}
