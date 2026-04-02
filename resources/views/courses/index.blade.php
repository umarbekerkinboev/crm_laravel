<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-neutral-100">Courses</h2>
            <a href="{{ route('courses.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Add Course</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="app-surface overflow-hidden rounded-2xl border border-gray-200/70 shadow-xl shadow-black/5 dark:border-neutral-800 dark:bg-neutral-900/85 dark:shadow-black/30">
                <div class="p-6 text-gray-900 dark:text-neutral-100">
                    @if (session('status'))
                        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-300">{{ session('status') }}</div>
                    @endif
                    <div class="overflow-x-auto rounded-2xl border border-gray-200/80 bg-white/90 dark:border-neutral-800 dark:bg-neutral-950/70">
                        <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-neutral-800">
                            <thead class="bg-gray-50 dark:bg-neutral-950/90">
                                <tr>
                                    <th class="px-4 py-3 text-left text-gray-700 dark:text-neutral-300">Course</th>
                                    <th class="px-4 py-3 text-left text-gray-700 dark:text-neutral-300">Code</th>
                                    <th class="px-4 py-3 text-left text-gray-700 dark:text-neutral-300">Weeks</th>
                                    <th class="px-4 py-3 text-left text-gray-700 dark:text-neutral-300">Groups</th>
                                    <th class="px-4 py-3 text-left text-gray-700 dark:text-neutral-300">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-neutral-800">
                                @forelse ($courses as $course)
                                    <tr class="transition-colors hover:bg-gray-50/80 dark:hover:bg-neutral-800/60">
                                        <td class="px-4 py-4"><div class="font-medium text-gray-900 dark:text-neutral-100">{{ $course->name }}</div><div class="text-gray-500 dark:text-neutral-500">{{ $course->is_active ? 'Active' : 'Inactive' }}</div></td>
                                        <td class="px-4 py-4 text-gray-700 dark:text-neutral-300">{{ $course->code }}</td>
                                        <td class="px-4 py-4 text-gray-700 dark:text-neutral-300">{{ $course->duration_weeks }}</td>
                                        <td class="px-4 py-4 text-gray-700 dark:text-neutral-300">{{ $course->groups_count }}</td>
                                        <td class="px-4 py-4"><div class="flex gap-3"><a href="{{ route('courses.show', $course) }}" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300">View</a><a href="{{ route('courses.edit', $course) }}" class="text-amber-600 hover:text-amber-800 dark:text-amber-400 dark:hover:text-amber-300">Edit</a><form method="POST" action="{{ route('courses.destroy', $course) }}">@csrf @method('DELETE')<button type="submit" class="text-rose-600 hover:text-rose-800 dark:text-rose-400 dark:hover:text-rose-300" onclick="return confirm('Delete this course?')">Delete</button></form></div></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500 dark:text-neutral-500">No courses found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-6">{{ $courses->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
