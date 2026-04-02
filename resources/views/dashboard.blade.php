<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight text-gray-800 dark:text-neutral-100">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    @php
        $quickLinks = [
            ['label' => 'Add Student', 'description' => 'Create a new student record and assign groups.', 'route' => route('students.create')],
            ['label' => 'Manage Groups', 'description' => 'Organize students into course groups.', 'route' => route('groups.index')],
            ['label' => 'Record Payment', 'description' => 'Track tuition and payment status.', 'route' => route('payments.create')],
            ['label' => 'Update Timetable', 'description' => 'Add upcoming sessions for groups.', 'route' => route('timetable_entries.create')],
        ];

        $steps = [
            ['title' => '1. Create courses', 'text' => 'Start by creating the courses your center offers, including duration and pricing.'],
            ['title' => '2. Build groups', 'text' => 'Create groups under each course so students can be assigned correctly.'],
            ['title' => '3. Add students', 'text' => 'Register students, upload their documents, and link them to one or more groups.'],
            ['title' => '4. Track activity', 'text' => 'Use payments and timetable sections to manage finance and upcoming lessons.'],
        ];
    @endphp

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <section class="app-surface overflow-hidden rounded-3xl border border-gray-200/70 shadow-xl shadow-black/5 dark:border-neutral-800 dark:bg-neutral-900/85 dark:shadow-black/30">
                <div class="grid gap-6 p-6 lg:grid-cols-[1.6fr_1fr] lg:p-8">
                    <div>
                        <p class="text-sm font-medium uppercase tracking-[0.18em] text-indigo-600 dark:text-indigo-400">CRM Workspace</p>
                        <h3 class="mt-3 text-3xl font-semibold text-gray-900 dark:text-neutral-100">A better starting point for your daily work</h3>
                        <p class="mt-4 max-w-2xl text-sm leading-7 text-gray-600 dark:text-neutral-400">
                            This dashboard gives you a quick walkthrough of the CRM so you always know what to do next:
                            create courses, open groups, add students, then manage payments and timetable entries.
                        </p>

                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="{{ route('students.create') }}" class="rounded-full bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-500">Create student</a>
                            <a href="{{ route('courses.index') }}" class="rounded-full border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:border-gray-400 hover:text-gray-900 dark:border-neutral-700 dark:text-neutral-300 dark:hover:border-neutral-500 dark:hover:text-neutral-100">Browse courses</a>
                        </div>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1">
                        <div class="rounded-2xl border border-gray-200/80 bg-white/80 p-4 dark:border-neutral-800 dark:bg-neutral-950/70">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-gray-500 dark:text-neutral-500">Students</p>
                            <p class="mt-3 text-3xl font-semibold text-gray-900 dark:text-neutral-100">{{ $stats['students'] }}</p>
                            <p class="mt-1 text-sm text-gray-600 dark:text-neutral-400">Visible to your account</p>
                        </div>
                        <div class="rounded-2xl border border-gray-200/80 bg-white/80 p-4 dark:border-neutral-800 dark:bg-neutral-950/70">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-gray-500 dark:text-neutral-500">Courses</p>
                            <p class="mt-3 text-3xl font-semibold text-gray-900 dark:text-neutral-100">{{ $stats['courses'] }}</p>
                            <p class="mt-1 text-sm text-gray-600 dark:text-neutral-400">Available in the system</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="grid gap-6 lg:grid-cols-4">
                <div class="rounded-2xl border border-gray-200/70 bg-white/85 p-5 shadow-lg shadow-black/5 dark:border-neutral-800 dark:bg-neutral-900/80 dark:shadow-black/20">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-gray-500 dark:text-neutral-500">Groups</p>
                    <p class="mt-3 text-3xl font-semibold text-gray-900 dark:text-neutral-100">{{ $stats['groups'] }}</p>
                    <p class="mt-2 text-sm text-gray-600 dark:text-neutral-400">Teaching groups currently configured</p>
                </div>
                <div class="rounded-2xl border border-gray-200/70 bg-white/85 p-5 shadow-lg shadow-black/5 dark:border-neutral-800 dark:bg-neutral-900/80 dark:shadow-black/20">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-gray-500 dark:text-neutral-500">Pending Payments</p>
                    <p class="mt-3 text-3xl font-semibold text-gray-900 dark:text-neutral-100">{{ $stats['pendingPayments'] }}</p>
                    <p class="mt-2 text-sm text-gray-600 dark:text-neutral-400">Payments not marked as paid yet</p>
                </div>
                <div class="rounded-2xl border border-gray-200/70 bg-white/85 p-5 shadow-lg shadow-black/5 dark:border-neutral-800 dark:bg-neutral-900/80 dark:shadow-black/20">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-gray-500 dark:text-neutral-500">Upcoming Sessions</p>
                    <p class="mt-3 text-3xl font-semibold text-gray-900 dark:text-neutral-100">{{ $stats['upcomingSessions'] }}</p>
                    <p class="mt-2 text-sm text-gray-600 dark:text-neutral-400">Timetable entries from today onward</p>
                </div>
                <div class="rounded-2xl border border-indigo-200/80 bg-indigo-50/90 p-5 shadow-lg shadow-black/5 dark:border-indigo-900/60 dark:bg-indigo-950/40 dark:shadow-black/20">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-indigo-700 dark:text-indigo-300">Tip</p>
                    <p class="mt-3 text-base font-semibold text-indigo-900 dark:text-indigo-100">Best workflow</p>
                    <p class="mt-2 text-sm leading-6 text-indigo-800 dark:text-indigo-200">Create the course first, then the group, then students, and finally payments and timetable entries.</p>
                </div>
            </section>

            <section class="grid gap-6 xl:grid-cols-[1.25fr_1fr]">
                <div class="app-surface rounded-3xl border border-gray-200/70 p-6 shadow-xl shadow-black/5 dark:border-neutral-800 dark:bg-neutral-900/85 dark:shadow-black/30">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-neutral-100">Quick Start Guide</h3>
                            <p class="mt-1 text-sm text-gray-600 dark:text-neutral-400">A short tutorial for using the CRM smoothly.</p>
                        </div>
                        <span class="rounded-full border border-gray-200 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-gray-500 dark:border-neutral-700 dark:text-neutral-400">Tutorial</span>
                    </div>

                    <div class="mt-6 grid gap-4">
                        @foreach ($steps as $step)
                            <div class="rounded-2xl border border-gray-200/80 bg-white/80 p-4 dark:border-neutral-800 dark:bg-neutral-950/70">
                                <p class="text-sm font-semibold text-gray-900 dark:text-neutral-100">{{ $step['title'] }}</p>
                                <p class="mt-1 text-sm leading-6 text-gray-600 dark:text-neutral-400">{{ $step['text'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="app-surface rounded-3xl border border-gray-200/70 p-6 shadow-xl shadow-black/5 dark:border-neutral-800 dark:bg-neutral-900/85 dark:shadow-black/30">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-neutral-100">Quick Actions</h3>
                        <div class="mt-5 grid gap-3">
                            @foreach ($quickLinks as $link)
                                <a href="{{ $link['route'] }}" class="rounded-2xl border border-gray-200/80 bg-white/80 p-4 transition hover:border-indigo-300 hover:bg-indigo-50/70 dark:border-neutral-800 dark:bg-neutral-950/70 dark:hover:border-indigo-800 dark:hover:bg-indigo-950/30">
                                    <p class="text-sm font-semibold text-gray-900 dark:text-neutral-100">{{ $link['label'] }}</p>
                                    <p class="mt-1 text-sm text-gray-600 dark:text-neutral-400">{{ $link['description'] }}</p>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="app-surface rounded-3xl border border-gray-200/70 p-6 shadow-xl shadow-black/5 dark:border-neutral-800 dark:bg-neutral-900/85 dark:shadow-black/30">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-neutral-100">Recent Groups</h3>
                        <div class="mt-5 space-y-3">
                            @forelse ($recentGroups as $group)
                                <div class="rounded-2xl border border-gray-200/80 bg-white/80 p-4 dark:border-neutral-800 dark:bg-neutral-950/70">
                                    <p class="text-sm font-semibold text-gray-900 dark:text-neutral-100">{{ $group->name }}</p>
                                    <p class="mt-1 text-sm text-gray-600 dark:text-neutral-400">{{ $group->course?->name ?? 'No course' }} | {{ $group->code }}</p>
                                </div>
                            @empty
                                <p class="rounded-2xl border border-dashed border-gray-300 p-4 text-sm text-gray-500 dark:border-neutral-700 dark:text-neutral-500">No groups yet. Create your first course and group to get started.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </section>

            <section class="app-surface rounded-3xl border border-gray-200/70 p-6 shadow-xl shadow-black/5 dark:border-neutral-800 dark:bg-neutral-900/85 dark:shadow-black/30">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-neutral-100">Upcoming Timetable</h3>
                        <p class="mt-1 text-sm text-gray-600 dark:text-neutral-400">The next sessions currently in the system.</p>
                    </div>
                    <a href="{{ route('timetable_entries.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300">Open timetable</a>
                </div>

                <div class="mt-5 grid gap-3 md:grid-cols-3">
                    @forelse ($upcomingEntries as $entry)
                        <div class="rounded-2xl border border-gray-200/80 bg-white/80 p-4 dark:border-neutral-800 dark:bg-neutral-950/70">
                            <p class="text-sm font-semibold text-gray-900 dark:text-neutral-100">{{ $entry->entry_date?->format('Y-m-d') }} | {{ $entry->start_time }}</p>
                            <p class="mt-2 text-sm text-gray-600 dark:text-neutral-400">{{ $entry->course?->name ?? 'No course' }}</p>
                            <p class="mt-1 text-sm text-gray-600 dark:text-neutral-400">{{ $entry->group?->name ?? 'No group' }}</p>
                        </div>
                    @empty
                        <div class="md:col-span-3 rounded-2xl border border-dashed border-gray-300 p-4 text-sm text-gray-500 dark:border-neutral-700 dark:text-neutral-500">
                            No upcoming timetable entries yet. Add one from the timetable section.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
