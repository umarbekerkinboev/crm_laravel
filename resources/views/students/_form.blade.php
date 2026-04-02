@php
    $selectedUserId = old('user_id', $student->user_id ?? auth()->id());
    $selectedGroups = collect(old('group_ids', $student->groups->pluck('id')->all() ?? []))->map(fn ($id) => (string) $id)->all();
@endphp

<div class="grid gap-6 md:grid-cols-2">
    @if (auth()->user()->isAdmin())
        <div>
            <x-input-label for="user_id" :value="__('Linked User')" />
            <select id="user_id" name="user_id" class="mt-1 block w-full rounded-md border-gray-300 bg-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-neutral-800 dark:bg-neutral-950 dark:text-neutral-100 dark:focus:border-indigo-400 dark:focus:ring-indigo-400">
                <option value="">Select a user</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" @selected((string) $selectedUserId === (string) $user->id)>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
            <x-input-error class="mt-2" :messages="$errors->get('user_id')" />
        </div>
    @else
        <div>
            <x-input-label :value="__('Linked User')" />
            <p class="mt-2 rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-700 dark:border-neutral-800 dark:bg-neutral-950 dark:text-neutral-300">
                {{ auth()->user()->name }} ({{ auth()->user()->email }})
            </p>
        </div>
    @endif

    <div>
        <x-input-label for="student_number" :value="__('Student Number')" />
        <x-text-input id="student_number" name="student_number" type="text" class="mt-1 block w-full" :value="old('student_number', $student->student_number)" required />
        <x-input-error class="mt-2" :messages="$errors->get('student_number')" />
    </div>

    <div>
        <x-input-label for="first_name" :value="__('First Name')" />
        <x-text-input id="first_name" name="first_name" type="text" class="mt-1 block w-full" :value="old('first_name', $student->first_name)" required />
        <x-input-error class="mt-2" :messages="$errors->get('first_name')" />
    </div>

    <div>
        <x-input-label for="last_name" :value="__('Last Name')" />
        <x-text-input id="last_name" name="last_name" type="text" class="mt-1 block w-full" :value="old('last_name', $student->last_name)" required />
        <x-input-error class="mt-2" :messages="$errors->get('last_name')" />
    </div>

    <div>
        <x-input-label for="email" :value="__('Email')" />
        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $student->email)" required />
        <x-input-error class="mt-2" :messages="$errors->get('email')" />
    </div>

    <div>
        <x-input-label for="phone" :value="__('Phone')" />
        <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $student->phone)" />
        <x-input-error class="mt-2" :messages="$errors->get('phone')" />
    </div>

    <div>
        <x-input-label for="date_of_birth" :value="__('Date of Birth')" />
        <x-text-input id="date_of_birth" name="date_of_birth" type="date" class="mt-1 block w-full" :value="old('date_of_birth', optional($student->date_of_birth)->format('Y-m-d'))" required />
        <x-input-error class="mt-2" :messages="$errors->get('date_of_birth')" />
    </div>

    <div>
        <x-input-label for="enrollment_date" :value="__('Enrollment Date')" />
        <x-text-input id="enrollment_date" name="enrollment_date" type="date" class="mt-1 block w-full" :value="old('enrollment_date', optional($student->enrollment_date)->format('Y-m-d'))" required />
        <x-input-error class="mt-2" :messages="$errors->get('enrollment_date')" />
    </div>

    <div class="md:col-span-2">
        <x-input-label for="address" :value="__('Address')" />
        <x-text-input id="address" name="address" type="text" class="mt-1 block w-full" :value="old('address', $student->address)" required />
        <x-input-error class="mt-2" :messages="$errors->get('address')" />
    </div>

    <div>
        <x-input-label for="city" :value="__('City')" />
        <select id="city" name="city" class="mt-1 block w-full rounded-md border-gray-300 bg-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-neutral-800 dark:bg-neutral-950 dark:text-neutral-100 dark:focus:border-indigo-400 dark:focus:ring-indigo-400">
            @foreach ($cities as $city)
                <option value="{{ $city }}" @selected(old('city', $student->city) === $city)>{{ $city }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('city')" />
    </div>

    <div>
        <x-input-label for="guardian_name" :value="__('Guardian Name')" />
        <x-text-input id="guardian_name" name="guardian_name" type="text" class="mt-1 block w-full" :value="old('guardian_name', $student->guardian_name)" />
        <x-input-error class="mt-2" :messages="$errors->get('guardian_name')" />
    </div>

    <div>
        <x-input-label for="guardian_phone" :value="__('Guardian Phone')" />
        <x-text-input id="guardian_phone" name="guardian_phone" type="text" class="mt-1 block w-full" :value="old('guardian_phone', $student->guardian_phone)" />
        <x-input-error class="mt-2" :messages="$errors->get('guardian_phone')" />
    </div>

    <div>
        <x-input-label :value="__('Contact Preference')" />
        <div class="mt-2 flex gap-6">
            @foreach ($contactPreferences as $value => $label)
                <label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-neutral-300">
                    <input type="radio" name="contact_preference" value="{{ $value }}" class="border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-neutral-700 dark:bg-neutral-900 dark:focus:ring-indigo-400" @checked(old('contact_preference', $student->contact_preference) === $value)>
                    <span>{{ $label }}</span>
                </label>
            @endforeach
        </div>
        <x-input-error class="mt-2" :messages="$errors->get('contact_preference')" />
    </div>

    <div>
        <x-input-label for="document" :value="__('Document')" />
        <input id="document" name="document" type="file" class="mt-1 block w-full text-sm text-gray-700 dark:text-neutral-300 file:mr-4 file:rounded-md file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-indigo-950/70 dark:file:text-indigo-300 dark:hover:file:bg-indigo-900/70" />
        @if ($student->document_path)
            <a href="{{ asset('storage/'.$student->document_path) }}" class="mt-2 inline-block text-sm text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300" target="_blank" rel="noreferrer">
                View current document
            </a>
        @endif
        <x-input-error class="mt-2" :messages="$errors->get('document')" />
    </div>

    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-neutral-300">
            <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-neutral-700 dark:bg-neutral-900 dark:focus:ring-indigo-400" @checked(old('is_active', $student->is_active))>
            <span>Active student</span>
        </label>
        <x-input-error class="mt-2" :messages="$errors->get('is_active')" />
    </div>

    <div class="md:col-span-2">
        <x-input-label :value="__('Assigned Groups')" />
        @if ($groups->isEmpty())
            <p class="mt-2 rounded-md border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-700 dark:border-amber-900 dark:bg-amber-950 dark:text-amber-300">
                No groups are available yet. Create groups first to assign them here.
            </p>
        @else
            <div class="mt-2 grid gap-3 md:grid-cols-2">
                @foreach ($groups as $group)
                    <label class="flex items-start gap-3 rounded-lg border border-gray-200 px-4 py-3 text-sm text-gray-700 dark:border-neutral-800 dark:bg-neutral-950/60 dark:text-neutral-300">
                        <input
                            type="checkbox"
                            name="group_ids[]"
                            value="{{ $group->id }}"
                            class="mt-1 rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-neutral-700 dark:bg-neutral-900 dark:focus:ring-indigo-400"
                            @checked(in_array((string) $group->id, $selectedGroups, true))
                        >
                        <span>
                            <span class="block font-medium text-gray-900 dark:text-neutral-100">{{ $group->name }}</span>
                            <span class="block text-xs text-gray-500 dark:text-neutral-500">
                                {{ $group->course?->name ?? 'No course' }} | {{ $group->code }}
                            </span>
                        </span>
                    </label>
                @endforeach
            </div>
        @endif
        <x-input-error class="mt-2" :messages="$errors->get('group_ids')" />
        <x-input-error class="mt-2" :messages="$errors->get('group_ids.*')" />
    </div>

    <div class="md:col-span-2">
        <x-input-label for="notes" :value="__('Notes')" />
        <textarea id="notes" name="notes" rows="4" class="mt-1 block w-full rounded-md border-gray-300 bg-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-neutral-800 dark:bg-neutral-950 dark:text-neutral-100 dark:focus:border-indigo-400 dark:focus:ring-indigo-400">{{ old('notes', $student->notes) }}</textarea>
        <x-input-error class="mt-2" :messages="$errors->get('notes')" />
    </div>
</div>

<div class="mt-6 flex items-center gap-4">
    <x-primary-button>{{ $submitLabel }}</x-primary-button>
    <a href="{{ route('students.index') }}" class="text-sm text-gray-600 hover:text-gray-900 dark:text-neutral-400 dark:hover:text-neutral-200">Cancel</a>
</div>
