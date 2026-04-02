<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-neutral-100">
                {{ $student->first_name }} {{ $student->last_name }}
            </h2>
            <div class="flex items-center gap-3">
                @can('update', $student)
                    <a href="{{ route('students.edit', $student) }}" class="rounded-md bg-amber-500 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-amber-400">
                        Edit
                    </a>
                @endcan
                <a href="{{ route('students.index') }}" class="text-sm text-gray-600 hover:text-gray-900 dark:text-neutral-400 dark:hover:text-neutral-200">Back to list</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-5xl space-y-6 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-300">
                    {{ session('status') }}
                </div>
            @endif

            <div class="app-surface overflow-hidden rounded-2xl border border-gray-200/70 shadow-xl shadow-black/5 dark:border-neutral-800 dark:bg-neutral-900/85 dark:shadow-black/30">
                <div class="grid gap-6 p-6 text-sm text-gray-700 dark:text-neutral-300 md:grid-cols-2">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Student Number</p>
                        <p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ $student->student_number }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Email</p>
                        <p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ $student->email }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Phone</p>
                        <p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ $student->phone ?: 'Not provided' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">City</p>
                        <p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ $student->city }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Date of Birth</p>
                        <p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ $student->date_of_birth?->format('Y-m-d') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Enrollment Date</p>
                        <p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ $student->enrollment_date?->format('Y-m-d') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Guardian</p>
                        <p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ $student->guardian_name ?: 'Not provided' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Guardian Phone</p>
                        <p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ $student->guardian_phone ?: 'Not provided' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Contact Preference</p>
                        <p class="mt-1 text-base capitalize text-gray-900 dark:text-neutral-100">{{ $student->contact_preference }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Status</p>
                        <p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ $student->is_active ? 'Active' : 'Inactive' }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Assigned Groups</p>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @forelse ($student->groups as $group)
                                <span class="inline-flex rounded-full bg-indigo-50 px-3 py-1 text-sm font-medium text-indigo-700 dark:bg-indigo-950/70 dark:text-indigo-300">
                                    {{ $group->name }} @if($group->course) <span class="ml-1 text-indigo-500 dark:text-indigo-400">({{ $group->course->name }})</span> @endif
                                </span>
                            @empty
                                <p class="text-base text-gray-900 dark:text-neutral-100">No groups assigned.</p>
                            @endforelse
                        </div>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Address</p>
                        <p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ $student->address }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Notes</p>
                        <p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ $student->notes ?: 'No notes added.' }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Document</p>
                        @if ($student->document_path)
                            <a href="{{ asset('storage/'.$student->document_path) }}" class="mt-1 inline-block text-base text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300" target="_blank" rel="noreferrer">
                                Open uploaded document
                            </a>
                        @else
                            <p class="mt-1 text-base text-gray-900 dark:text-neutral-100">No document uploaded.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
