<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class AdminUserController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->withCount(['volunteers', 'events'])
            ->orderBy('id')
            ->get();

        return view('admin_users.index', [
            'users' => $users,
            'roles' => User::ROLES,
        ]);
    }

    public function show(User $adminUser): RedirectResponse
    {
        return redirect()->route('admin-users.edit', $adminUser);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'name' => trim((string) $request->input('name', '')),
            'email' => mb_strtolower(trim((string) $request->input('email', ''))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'role' => ['required', Rule::in(User::ROLES)],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        ActivityLogger::forModel(
            action: 'created',
            subject: $user,
            label: "{$user->name} ({$user->role})",
            description: "Created {$user->role} account for {$user->email}.",
        );

        return redirect()
            ->route('admin-users.index')
            ->with('success', "Administrator account {$user->name} ({$user->role}) created.");
    }

    public function edit(User $adminUser): View
    {
        return view('admin_users.edit', [
            'adminUser' => $adminUser,
            'roles' => User::ROLES,
        ]);
    }

    public function update(Request $request, User $adminUser): RedirectResponse
    {
        $request->merge([
            'name' => trim((string) $request->input('name', '')),
            'email' => mb_strtolower(trim((string) $request->input('email', ''))),
            'password' => $request->filled('password') ? $request->input('password') : null,
            'password_confirmation' => $request->filled('password_confirmation') ? $request->input('password_confirmation') : null,
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', Rule::unique('users', 'email')->ignore($adminUser->id)],
            'role' => ['required', Rule::in(User::ROLES)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (
            $adminUser->isSuperAdmin()
            && $validated['role'] !== User::ROLE_SUPER_ADMIN
            && User::query()->where('role', User::ROLE_SUPER_ADMIN)->count() <= 1
        ) {
            return back()->withInput()->with('error', 'Cannot demote the only remaining Super Administrator.');
        }

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $adminUser->update($payload);

        ActivityLogger::forModel(
            action: 'updated',
            subject: $adminUser,
            label: "{$adminUser->name} ({$adminUser->role})",
            description: "Updated administrator account {$adminUser->email} ({$adminUser->role}).",
        );

        return redirect()
            ->route('admin-users.index')
            ->with('success', "Administrator {$adminUser->name} updated.");
    }

    public function destroy(Request $request, User $adminUser): RedirectResponse
    {
        if ($request->user()?->id === $adminUser->id) {
            return back()->with('error', 'You cannot delete your currently signed-in account.');
        }

        if ($adminUser->isSuperAdmin() && User::query()->where('role', User::ROLE_SUPER_ADMIN)->count() <= 1) {
            return back()->with('error', 'Cannot delete the only remaining Super Administrator.');
        }

        $email = $adminUser->email;
        $id = $adminUser->id;

        try {
            DB::table('sessions')->where('user_id', $id)->delete();
            $adminUser->delete();

            ActivityLogger::log(
                action: 'deleted',
                subjectType: 'User',
                subjectId: $id,
                subjectLabel: $email,
                description: "Deleted administrator account {$email}.",
            );

            return redirect()
                ->route('admin-users.index')
                ->with('success', "Administrator account {$email} deleted.");
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('error', 'Unable to delete this administrator account right now.');
        }
    }
}
