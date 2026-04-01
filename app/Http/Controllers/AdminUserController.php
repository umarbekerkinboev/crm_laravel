<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    /**
     * Display the user management page.
     */
    public function index(): View
    {
        $users = User::query()
            ->with('student')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Update the specified user's role.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'string', Rule::in(['admin', 'user'])],
        ]);

        if ($user->isAdmin() && $validated['role'] === 'user' && User::admins()->count() === 1) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'At least one admin user must remain.');
        }

        $user->role = $validated['role'];
        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'User role updated successfully.');
    }
}
