<?php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Shared\Enums\UserRole;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Enum;

class UserController extends Controller
{
    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => ['required', new Enum(UserRole::class)],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        // Log action in audit logs
        \App\Models\AuditLog::create([
            'user_id' => auth()->id(),
            'event' => 'CREATE_USER',
            'description' => 'Membuat user baru: ' . $validated['name'] . ' (' . $validated['email'] . ') dengan role ' . $validated['role'] . '.',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->back()->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'role' => ['required', new Enum(UserRole::class)],
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        // Log action in audit logs
        \App\Models\AuditLog::create([
            'user_id' => auth()->id(),
            'event' => 'UPDATE_USER',
            'description' => 'Memperbarui profil/role user: ' . $user->name . ' (' . $user->email . ').',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->back()->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $userName = $user->name;
        $userEmail = $user->email;
        $user->delete();

        // Log action in audit logs
        \App\Models\AuditLog::create([
            'user_id' => auth()->id(),
            'event' => 'DELETE_USER',
            'description' => 'Menghapus user: ' . $userName . ' (' . $userEmail . ').',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->back()->with('success', 'User berhasil dihapus.');
    }
}
