<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input-label for="student_id" :value="__('Student')" />
        <select id="student_id" name="student_id" class="mt-1 block w-full rounded-md border-gray-300 bg-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-neutral-800 dark:bg-neutral-950 dark:text-neutral-100 dark:focus:border-indigo-400 dark:focus:ring-indigo-400">
            <option value="">Select a student</option>
            @foreach ($students as $student)
                <option value="{{ $student->id }}" @selected((string) old('student_id', $payment->student_id) === (string) $student->id)>{{ $student->first_name }} {{ $student->last_name }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('student_id')" />
    </div>
    <div>
        <x-input-label for="course_id" :value="__('Course')" />
        <select id="course_id" name="course_id" class="mt-1 block w-full rounded-md border-gray-300 bg-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-neutral-800 dark:bg-neutral-950 dark:text-neutral-100 dark:focus:border-indigo-400 dark:focus:ring-indigo-400">
            <option value="">Optional course</option>
            @foreach ($courses as $course)
                <option value="{{ $course->id }}" @selected((string) old('course_id', $payment->course_id) === (string) $course->id)>{{ $course->name }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('course_id')" />
    </div>
    <div>
        <x-input-label for="amount" :value="__('Amount')" />
        <x-text-input id="amount" name="amount" type="number" min="0" step="0.01" class="mt-1 block w-full" :value="old('amount', $payment->amount)" required />
        <x-input-error class="mt-2" :messages="$errors->get('amount')" />
    </div>
    <div>
        <x-input-label for="status" :value="__('Status')" />
        <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 bg-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-neutral-800 dark:bg-neutral-950 dark:text-neutral-100 dark:focus:border-indigo-400 dark:focus:ring-indigo-400">
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(old('status', $payment->status) === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('status')" />
    </div>
    <div>
        <x-input-label for="due_date" :value="__('Due Date')" />
        <x-text-input id="due_date" name="due_date" type="date" class="mt-1 block w-full" :value="old('due_date', optional($payment->due_date)->format('Y-m-d'))" required />
        <x-input-error class="mt-2" :messages="$errors->get('due_date')" />
    </div>
    <div>
        <x-input-label for="paid_at" :value="__('Paid Date')" />
        <x-text-input id="paid_at" name="paid_at" type="date" class="mt-1 block w-full" :value="old('paid_at', optional($payment->paid_at)->format('Y-m-d'))" />
        <x-input-error class="mt-2" :messages="$errors->get('paid_at')" />
    </div>
    <div class="md:col-span-2">
        <x-input-label for="reference" :value="__('Reference')" />
        <x-text-input id="reference" name="reference" type="text" class="mt-1 block w-full" :value="old('reference', $payment->reference)" />
        <x-input-error class="mt-2" :messages="$errors->get('reference')" />
    </div>
</div>
<div class="mt-6 flex items-center gap-4">
    <x-primary-button>{{ $submitLabel }}</x-primary-button>
    <a href="{{ route('payments.index') }}" class="text-sm text-gray-600 hover:text-gray-900 dark:text-neutral-400 dark:hover:text-neutral-200">Cancel</a>
</div>
