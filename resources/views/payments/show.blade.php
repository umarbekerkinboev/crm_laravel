<x-app-layout>
    <x-slot name="header"><div class="flex items-center justify-between"><h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-neutral-100">Payment #{{ $payment->id }}</h2><div class="flex gap-3"><a href="{{ route('payments.edit', $payment) }}" class="rounded-md bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-400">Edit</a><a href="{{ route('payments.index') }}" class="text-sm text-gray-600 hover:text-gray-900 dark:text-neutral-400 dark:hover:text-neutral-200">Back to list</a></div></div></x-slot>
    <div class="py-12"><div class="mx-auto max-w-5xl space-y-6 sm:px-6 lg:px-8">
        @if (session('status'))<div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-300">{{ session('status') }}</div>@endif
        <div class="app-surface overflow-hidden rounded-2xl border border-gray-200/70 shadow-xl shadow-black/5 dark:border-neutral-800 dark:bg-neutral-900/85 dark:shadow-black/30"><div class="grid gap-6 p-6 text-sm text-gray-700 dark:text-neutral-300 md:grid-cols-2">
            <div><p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Student</p><p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ $payment->student?->first_name }} {{ $payment->student?->last_name }}</p></div>
            <div><p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Course</p><p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ $payment->course?->name ?: 'Not linked' }}</p></div>
            <div><p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Amount</p><p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ number_format((float) $payment->amount, 2) }}</p></div>
            <div><p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Status</p><p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ ucfirst($payment->status) }}</p></div>
            <div><p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Due Date</p><p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ $payment->due_date?->format('Y-m-d') }}</p></div>
            <div><p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Paid Date</p><p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ $payment->paid_at?->format('Y-m-d') ?: 'Not paid yet' }}</p></div>
            <div class="md:col-span-2"><p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-neutral-500">Reference</p><p class="mt-1 text-base text-gray-900 dark:text-neutral-100">{{ $payment->reference ?: 'No reference provided.' }}</p></div>
        </div></div>
    </div></div>
</x-app-layout>
