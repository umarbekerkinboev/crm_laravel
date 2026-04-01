<x-app-layout>
    <x-slot name="header"><div class="flex items-center justify-between"><h2 class="text-xl font-semibold leading-tight text-gray-800">Groups</h2><a href="{{ route('groups.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Add Group</a></div></x-slot>
    <div class="py-12"><div class="mx-auto max-w-7xl sm:px-6 lg:px-8"><div class="overflow-hidden bg-white shadow-sm sm:rounded-lg"><div class="p-6 text-gray-900">
        @if (session('status'))<div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('status') }}</div>@endif
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-gray-200 text-sm"><thead class="bg-gray-50"><tr><th class="px-4 py-3 text-left">Group</th><th class="px-4 py-3 text-left">Course</th><th class="px-4 py-3 text-left">Students</th><th class="px-4 py-3 text-left">Actions</th></tr></thead><tbody class="divide-y divide-gray-200">
            @forelse ($groups as $group)
                <tr>
                    <td class="px-4 py-3"><div class="font-medium">{{ $group->name }}</div><div class="text-gray-500">{{ $group->code }}</div></td>
                    <td class="px-4 py-3">{{ $group->course?->name }}</td>
                    <td class="px-4 py-3">{{ $group->students->count() }}</td>
                    <td class="px-4 py-3"><div class="flex gap-3"><a href="{{ route('groups.show', $group) }}" class="text-indigo-600 hover:text-indigo-800">View</a><a href="{{ route('groups.edit', $group) }}" class="text-amber-600 hover:text-amber-800">Edit</a><form method="POST" action="{{ route('groups.destroy', $group) }}">@csrf @method('DELETE')<button type="submit" class="text-rose-600 hover:text-rose-800" onclick="return confirm('Delete this group?')">Delete</button></form></div></td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">No groups found.</td></tr>
            @endforelse
        </tbody></table></div>
        <div class="mt-6">{{ $groups->links() }}</div>
    </div></div></div></div>
</x-app-layout>
