<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input-label for="course_id" :value="__('Course')" />
        <select id="course_id" name="course_id" class="mt-1 block w-full rounded-md border-gray-300 bg-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-neutral-800 dark:bg-neutral-950 dark:text-neutral-100 dark:focus:border-indigo-400 dark:focus:ring-indigo-400">
            <option value="">Select a course</option>
            @foreach ($courses as $course)
                <option value="{{ $course->id }}" @selected((string) old('course_id', $timetableEntry->course_id) === (string) $course->id)>{{ $course->name }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('course_id')" />
    </div>
    <div>
        <x-input-label for="group_id" :value="__('Group')" />
        <select id="group_id" name="group_id" class="mt-1 block w-full rounded-md border-gray-300 bg-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-neutral-800 dark:bg-neutral-950 dark:text-neutral-100 dark:focus:border-indigo-400 dark:focus:ring-indigo-400">
            <option value="">Select a group</option>
            @foreach ($groups as $group)
                <option value="{{ $group->id }}" @selected((string) old('group_id', $timetableEntry->group_id) === (string) $group->id)>{{ $group->name }} ({{ $group->course?->name }})</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('group_id')" />
    </div>
    <div>
        <x-input-label for="day_of_week" :value="__('Day of Week')" />
        <select id="day_of_week" name="day_of_week" class="mt-1 block w-full rounded-md border-gray-300 bg-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-neutral-800 dark:bg-neutral-950 dark:text-neutral-100 dark:focus:border-indigo-400 dark:focus:ring-indigo-400">
            @foreach ($daysOfWeek as $day)
                <option value="{{ $day }}" @selected(old('day_of_week', $timetableEntry->day_of_week) === $day)>{{ ucfirst($day) }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('day_of_week')" />
    </div>
    <div>
        <x-input-label for="entry_date" :value="__('Entry Date')" />
        <x-text-input id="entry_date" name="entry_date" type="date" class="mt-1 block w-full" :value="old('entry_date', optional($timetableEntry->entry_date)->format('Y-m-d'))" required />
        <x-input-error class="mt-2" :messages="$errors->get('entry_date')" />
    </div>
    <div>
        <x-input-label for="start_time" :value="__('Start Time')" />
        <x-text-input id="start_time" name="start_time" type="time" class="mt-1 block w-full" :value="old('start_time', $timetableEntry->start_time ? substr($timetableEntry->start_time, 0, 5) : '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('start_time')" />
    </div>
    <div>
        <x-input-label for="end_time" :value="__('End Time')" />
        <x-text-input id="end_time" name="end_time" type="time" class="mt-1 block w-full" :value="old('end_time', $timetableEntry->end_time ? substr($timetableEntry->end_time, 0, 5) : '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('end_time')" />
    </div>
    <div>
        <x-input-label for="room" :value="__('Room')" />
        <x-text-input id="room" name="room" type="text" class="mt-1 block w-full" :value="old('room', $timetableEntry->room)" />
        <x-input-error class="mt-2" :messages="$errors->get('room')" />
    </div>
    <div class="flex items-center">
        <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-neutral-300">
            <input type="checkbox" name="is_online" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-neutral-700 dark:bg-neutral-900 dark:focus:ring-indigo-400" @checked(old('is_online', $timetableEntry->is_online))>
            <span>Online session</span>
        </label>
    </div>
</div>
<div class="mt-6 flex items-center gap-4">
    <x-primary-button>{{ $submitLabel }}</x-primary-button>
    <a href="{{ route('timetable_entries.index') }}" class="text-sm text-gray-600 hover:text-gray-900 dark:text-neutral-400 dark:hover:text-neutral-200">Cancel</a>
</div>
