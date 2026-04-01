<x-app-layout>
    <x-slot name="header"><div class="flex items-center justify-between"><h2 class="text-xl font-semibold leading-tight text-gray-800">Timetable Entries</h2><a href="{{ route('timetable-entries.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Add Entry</a></div></x-slot>
    <div class="py-12"><div class="mx-auto max-w-7xl sm:px-6 lg:px-8"><div class="overflow-hidden bg-white shadow-sm sm:rounded-lg"><div class="p-6 text-gray-900">
        @if (session('status'))<div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('status') }}</div>@endif
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-gray-200 text-sm"><thead class="bg-gray-50"><tr><th class="px-4 py-3 text-left">Date</th><th class="px-4 py-3 text-left">Course / Group</th><th class="px-4 py-3 text-left">Time</th><th class="px-4 py-3 text-left">Actions</th></tr></thead><tbody class="divide-y divide-gray-200">
            @forelse ($timetableEntries as $entry)
                <tr>
                    <td class="px-4 py-3"><div class="font-medium">{{ $entry->entry_date?->format('Y-m-d') }}</div><div class="text-gray-500">{{ ucfirst($entry->day_of_week) }}</div></td>
                    <td class="px-4 py-3"><div>{{ $entry->course?->name }}</div><div class="text-gray-500">{{ $entry->group?->name }}</div></td>
                    <td class="px-4 py-3">{{ $entry->start_time }} - {{ $entry->end_time }}</td>
                    <td class="px-4 py-3"><div class="flex gap-3"><a href="{{ route('timetable-entries.show', $entry) }}" class="text-indigo-600 hover:text-indigo-800">View</a><a href="{{ route('timetable-entries.edit', $entry) }}" class="text-amber-600 hover:text-amber-800">Edit</a><form method="POST" action="{{ route('timetable-entries.destroy', $entry) }}">@csrf @method('DELETE')<button type="submit" class="text-rose-600 hover:text-rose-800" onclick="return confirm('Delete this timetable entry?')">Delete</button></form></div></td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">No timetable entries found.</td></tr>
            @endforelse
        </tbody></table></div>
        <div class="mt-6">{{ $timetableEntries->links() }}</div>
    </div></div></div></div>
</x-app-layout>
