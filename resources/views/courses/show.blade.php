<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">{{ $course->name }}</h2>
            <div class="flex gap-3">
                <a href="{{ route('courses.edit', $course) }}" class="rounded-md bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-400">Edit</a>
                <a href="{{ route('courses.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Back to list</a>
            </div>
        </div>
    </x-slot>
    <div class="py-12"><div class="mx-auto max-w-5xl space-y-6 sm:px-6 lg:px-8">
        @if (session('status'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('status') }}</div>
        @endif
        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg"><div class="grid gap-6 p-6 text-sm text-gray-700 md:grid-cols-2">
            <div><p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Code</p><p class="mt-1 text-base text-gray-900">{{ $course->code }}</p></div>
            <div><p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Duration</p><p class="mt-1 text-base text-gray-900">{{ $course->duration_weeks }} weeks</p></div>
            <div><p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Price</p><p class="mt-1 text-base text-gray-900">{{ number_format((float) $course->price, 2) }}</p></div>
            <div><p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Status</p><p class="mt-1 text-base text-gray-900">{{ $course->is_active ? 'Active' : 'Inactive' }}</p></div>
            <div class="md:col-span-2"><p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Description</p><p class="mt-1 text-base text-gray-900">{{ $course->description ?: 'No description added.' }}</p></div>
            <div class="md:col-span-2"><p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Groups</p><div class="mt-2 flex flex-wrap gap-2">@forelse ($course->groups as $group)<span class="inline-flex rounded-full bg-indigo-50 px-3 py-1 text-sm font-medium text-indigo-700">{{ $group->name }}</span>@empty <p class="text-base text-gray-900">No groups assigned.</p>@endforelse</div></div>
        </div></div>
    </div></div>
</x-app-layout>
