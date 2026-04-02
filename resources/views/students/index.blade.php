<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-neutral-100">
                {{ __('Students') }}
            </h2>
            @can('create', \App\Models\Student::class)
                <a href="{{ route('students.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">
                    Add Student
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-300">
                    {{ session('status') }}
                </div>
            @endif

            <div class="app-surface overflow-hidden rounded-2xl border border-gray-200/70 shadow-xl shadow-black/5 dark:border-neutral-800 dark:bg-neutral-900/85 dark:shadow-black/30">
                <div class="p-6 text-gray-900 dark:text-neutral-100">
                    @if ($students->isEmpty())
                        <p class="text-sm text-gray-600 dark:text-neutral-400">No students found yet.</p>
                    @else
                        <div class="overflow-x-auto rounded-2xl border border-gray-200/80 bg-white/90 dark:border-neutral-800 dark:bg-neutral-950/70">
                            <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-neutral-800">
                                <thead class="bg-gray-50 dark:bg-neutral-950/90">
                                    <tr>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-neutral-300">Student</th>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-neutral-300">Number</th>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-neutral-300">City</th>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-neutral-300">Status</th>
                                        <th class="px-4 py-3 text-left font-semibold text-gray-600 dark:text-neutral-300">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white dark:divide-neutral-800 dark:bg-transparent">
                                    @foreach ($students as $student)
                                        <tr class="transition-colors hover:bg-gray-50/80 dark:hover:bg-neutral-800/60">
                                            <td class="px-4 py-3">
                                                <div class="font-medium text-gray-900 dark:text-neutral-100">{{ $student->first_name }} {{ $student->last_name }}</div>
                                                <div class="text-gray-500 dark:text-neutral-500">{{ $student->email }}</div>
                                                <div class="mt-2 flex flex-wrap gap-2">
                                                    @forelse ($student->groups as $group)
                                                        <span class="inline-flex rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-700 dark:bg-indigo-950/70 dark:text-indigo-300">
                                                            {{ $group->name }}
                                                        </span>
                                                    @empty
                                                        <span class="text-xs text-gray-400 dark:text-neutral-500">No groups assigned</span>
                                                    @endforelse
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 text-gray-700 dark:text-neutral-300">{{ $student->student_number }}</td>
                                            <td class="px-4 py-3 text-gray-700 dark:text-neutral-300">{{ $student->city }}</td>
                                            <td class="px-4 py-3">
                                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $student->is_active ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-gray-100 text-gray-600 dark:bg-neutral-800 dark:text-neutral-300' }}">
                                                    {{ $student->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="flex flex-wrap gap-3">
                                                    <a href="{{ route('students.show', $student) }}" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300">View</a>
                                                    @can('update', $student)
                                                        <a href="{{ route('students.edit', $student) }}" class="text-amber-600 hover:text-amber-800 dark:text-amber-400 dark:hover:text-amber-300">Edit</a>
                                                    @endcan
                                                    @can('delete', $student)
                                                        <form method="POST" action="{{ route('students.destroy', $student) }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-rose-600 hover:text-rose-800 dark:text-rose-400 dark:hover:text-rose-300" onclick="return confirm('Delete this student?')">Delete</button>
                                                        </form>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-6">
                            {{ $students->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
