<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-neutral-100">User Management</h2>
            <span class="rounded-full bg-indigo-50 px-3 py-1 text-sm font-medium text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300">Admin Only</span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="app-surface overflow-hidden rounded-2xl border border-gray-200/70 shadow-xl shadow-black/5 dark:border-neutral-800 dark:bg-neutral-900/85 dark:shadow-black/30">
                <div class="p-6 text-gray-900 dark:text-neutral-100">
                    @if (session('status'))
                        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-300">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700 dark:border-rose-900 dark:bg-rose-950 dark:text-rose-300">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto rounded-2xl border border-gray-200/80 bg-white/90 dark:border-neutral-800 dark:bg-neutral-950/70">
                        <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-neutral-800">
                            <thead class="bg-gray-50 dark:bg-neutral-950/90">
                                <tr>
                                    <th class="px-4 py-3 text-left text-gray-700 dark:text-neutral-300">User</th>
                                    <th class="px-4 py-3 text-left text-gray-700 dark:text-neutral-300">Current Role</th>
                                    <th class="px-4 py-3 text-left text-gray-700 dark:text-neutral-300">Linked Student</th>
                                    <th class="px-4 py-3 text-left text-gray-700 dark:text-neutral-300">Change Role</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-neutral-800">
                                @forelse ($users as $user)
                                    <tr class="transition-colors hover:bg-gray-50/80 dark:hover:bg-neutral-800/60">
                                        <td class="px-4 py-3">
                                            <div class="font-medium text-gray-900 dark:text-neutral-100">{{ $user->name }}</div>
                                            <div class="text-gray-500 dark:text-neutral-500">{{ $user->email }}</div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $user->role === 'admin' ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300' : 'bg-gray-100 text-gray-700 dark:bg-neutral-800 dark:text-neutral-300' }}">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-gray-700 dark:text-neutral-300">
                                            @if ($user->student)
                                                {{ $user->student->first_name }} {{ $user->student->last_name }}
                                            @else
                                                No student linked
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="flex items-center gap-3">
                                                @csrf
                                                @method('PATCH')
                                                <select name="role" class="rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-100">
                                                    <option value="user" @selected($user->role === 'user')>User</option>
                                                    <option value="admin" @selected($user->role === 'admin')>Admin</option>
                                                </select>
                                                <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-500">
                                                    Save
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-6 text-center text-gray-500 dark:text-neutral-500">No users found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
