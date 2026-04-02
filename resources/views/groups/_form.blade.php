<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input-label for="course_id" :value="__('Course')" />
        <select id="course_id" name="course_id" class="mt-1 block w-full rounded-md border-gray-300 bg-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-neutral-800 dark:bg-neutral-950 dark:text-neutral-100 dark:focus:border-indigo-400 dark:focus:ring-indigo-400">
            <option value="">Select a course</option>
            @foreach ($courses as $course)
                <option value="{{ $course->id }}" @selected((string) old('course_id', $group->course_id) === (string) $course->id)>{{ $course->name }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('course_id')" />
    </div>
    <div>
        <x-input-label for="name" :value="__('Name')" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $group->name)" required />
        <x-input-error class="mt-2" :messages="$errors->get('name')" />
    </div>
    <div>
        <x-input-label for="code" :value="__('Code')" />
        <x-text-input id="code" name="code" type="text" class="mt-1 block w-full" :value="old('code', $group->code)" required />
        <x-input-error class="mt-2" :messages="$errors->get('code')" />
    </div>
    <div>
        <x-input-label for="capacity" :value="__('Capacity')" />
        <x-text-input id="capacity" name="capacity" type="number" min="0" class="mt-1 block w-full" :value="old('capacity', $group->capacity)" required />
        <x-input-error class="mt-2" :messages="$errors->get('capacity')" />
    </div>
    <div>
        <x-input-label for="start_date" :value="__('Start Date')" />
        <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" :value="old('start_date', optional($group->start_date)->format('Y-m-d'))" required />
        <x-input-error class="mt-2" :messages="$errors->get('start_date')" />
    </div>
    <div>
        <x-input-label for="end_date" :value="__('End Date')" />
        <x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full" :value="old('end_date', optional($group->end_date)->format('Y-m-d'))" />
        <x-input-error class="mt-2" :messages="$errors->get('end_date')" />
    </div>
    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-neutral-300">
            <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-neutral-700 dark:bg-neutral-900 dark:focus:ring-indigo-400" @checked(old('is_active', $group->is_active))>
            <span>Active group</span>
        </label>
    </div>
</div>
<div class="mt-6 flex items-center gap-4">
    <x-primary-button>{{ $submitLabel }}</x-primary-button>
    <a href="{{ route('groups.index') }}" class="text-sm text-gray-600 hover:text-gray-900 dark:text-neutral-400 dark:hover:text-neutral-200">Cancel</a>
</div>
