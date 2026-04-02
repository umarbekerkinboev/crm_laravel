@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-medium text-gray-700 dark:text-neutral-300']) }}>
    {{ $value ?? $slot }}
</label>
