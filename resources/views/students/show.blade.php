<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ $student->first_name }} {{ $student->last_name }}
            </h2>
            <div class="flex items-center gap-3">
                @can('update', $student)
                    <a href="{{ route('students.edit', $student) }}" class="rounded-md bg-amber-500 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-amber-400">
                        Edit
                    </a>
                @endcan
                <a href="{{ route('students.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Back to list</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-5xl space-y-6 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="grid gap-6 p-6 text-sm text-gray-700 md:grid-cols-2">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Student Number</p>
                        <p class="mt-1 text-base text-gray-900">{{ $student->student_number }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Email</p>
                        <p class="mt-1 text-base text-gray-900">{{ $student->email }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Phone</p>
                        <p class="mt-1 text-base text-gray-900">{{ $student->phone ?: 'Not provided' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">City</p>
                        <p class="mt-1 text-base text-gray-900">{{ $student->city }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Date of Birth</p>
                        <p class="mt-1 text-base text-gray-900">{{ $student->date_of_birth?->format('Y-m-d') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Enrollment Date</p>
                        <p class="mt-1 text-base text-gray-900">{{ $student->enrollment_date?->format('Y-m-d') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Guardian</p>
                        <p class="mt-1 text-base text-gray-900">{{ $student->guardian_name ?: 'Not provided' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Guardian Phone</p>
                        <p class="mt-1 text-base text-gray-900">{{ $student->guardian_phone ?: 'Not provided' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Contact Preference</p>
                        <p class="mt-1 text-base capitalize text-gray-900">{{ $student->contact_preference }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Status</p>
                        <p class="mt-1 text-base text-gray-900">{{ $student->is_active ? 'Active' : 'Inactive' }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Assigned Groups</p>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @forelse ($student->groups as $group)
                                <span class="inline-flex rounded-full bg-indigo-50 px-3 py-1 text-sm font-medium text-indigo-700">
                                    {{ $group->name }} @if($group->course) <span class="ml-1 text-indigo-500">({{ $group->course->name }})</span> @endif
                                </span>
                            @empty
                                <p class="text-base text-gray-900">No groups assigned.</p>
                            @endforelse
                        </div>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Address</p>
                        <p class="mt-1 text-base text-gray-900">{{ $student->address }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Notes</p>
                        <p class="mt-1 text-base text-gray-900">{{ $student->notes ?: 'No notes added.' }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Document</p>
                        @if ($student->document_path)
                            <a href="{{ asset('storage/'.$student->document_path) }}" class="mt-1 inline-block text-base text-indigo-600 hover:text-indigo-800" target="_blank" rel="noreferrer">
                                Open uploaded document
                            </a>
                        @else
                            <p class="mt-1 text-base text-gray-900">No document uploaded.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
