<x-app-layout>
    <x-slot name="header"><div class="flex items-center justify-between"><h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-neutral-100">Timetable Entry</h2><div class="flex gap-3"><a href="{{ route('timetable-entries.edit', $timetableEntry) }}" class="rounded-md bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-400">Edit</a><a href="{{ route('timetable-entries.index') }}" class="text-sm text-gray-600 hover:text-gray-900 dark:text-neutral-400 dark:hover:text-neutral-200">Back to list</a></div></div></x-slot>
    <div class="py-12"><div class="mx-auto max-w-5xl space-y-6 sm:px-6 lg:px-8">
        @if (session('status'))<div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-300">{{ session('status') }}</div>@endif
        <div class="app-surface overflow-hidden rounded-2xl border border-gray-200/70 shadow-xl shadow-black/5 dark:border-neutral-800 dark:bg-neutral-900/85 dark:shadow-black/30"><div class="grid gap-6 p-6 text-sm text-gray-700 dark:text-neutral-300 md:grid-cols-2">
            <div><p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Course</p><p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ $timetableEntry->course?->name }}</p></div>
            <div><p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Group</p><p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ $timetableEntry->group?->name }}</p></div>
            <div><p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Day</p><p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ ucfirst($timetableEntry->day_of_week) }}</p></div>
            <div><p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Date</p><p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ $timetableEntry->entry_date?->format('Y-m-d') }}</p></div>
            <div><p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Time</p><p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ $timetableEntry->start_time }} - {{ $timetableEntry->end_time }}</p></div>
            <div><p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Mode</p><p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ $timetableEntry->is_online ? 'Online' : 'In person' }}</p></div>
            <div class="md:col-span-2"><p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Room</p><p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ $timetableEntry->room ?: 'No room set.' }}</p></div>
        </div></div>
    </div></div>
</x-app-layout>
