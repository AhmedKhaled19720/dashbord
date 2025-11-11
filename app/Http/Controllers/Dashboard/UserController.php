<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{

    public function index(Request $request)
    {
        if ($redirect = checkPermission('users.view')) {
            return $redirect;
        }

        $query = User::query();

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Role filter
        if ($request->filled('role')) {
            $query->whereHas('roles', function($q) use ($request) {
                $q->where('roles.id', $request->role);
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        // Date from filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        // Date to filter
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $users = $query->latest()->paginate()->appends($request->query());
        $roles = Role::orderBy('name')->get();

        return view('dashboard.users.index', compact('users', 'roles'));
    }

    public function create()
    {
        if ($redirect = checkPermission('users.create')) {
            return $redirect;
        }

        $roles = Role::orderBy('name')->get();
        /** @var \App\Models\User|null $currentUser */
        $currentUser = Auth::user();
        // Hide super_admin role unless current user is super admin
        if (!$currentUser?->hasRole('super_admin')) {
            $roles = $roles->filter(fn($role) => $role->name !== 'super_admin');
        }

        return view('dashboard.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        if ($redirect = checkPermission('users.create')) {
            return $redirect;
        }

        $validated = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','unique:users,email'],
            'phone' => ['nullable','string','max:20'],
            'code' => ['nullable','string','max:20','unique:users,code','regex:/^[0-9]+$/'],
            'password' => ['required','confirmed','min:6'],
            'is_active' => ['nullable','boolean'],
            'role' => ['required', 'exists:roles,id'],
        ]);

        // Generate code automatically if not provided
        if (empty($validated['code'])) {
            $validated['code'] = generateUserCode();
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'code' => $validated['code'],
            'password' => Hash::make($validated['password']),
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        // Assign role to user
        $role = Role::findOrFail($validated['role']);
        $user->assignRole($role);

        return redirect()->route('dashboard.users.index')->with('success', 'User created successfully');
    }

    public function show(User $user)
    {
        if ($redirect = checkPermission('users.view')) {
            return $redirect;
        }

        return view('dashboard.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        if ($redirect = checkPermission('users.edit')) {
            return $redirect;
        }

        $roles = Role::orderBy('name')->get();
        /** @var \App\Models\User|null $currentUser */
        $currentUser = Auth::user();
        // Hide super_admin role unless current user is super admin
        if (!$currentUser?->hasRole('super_admin')) {
            $roles = $roles->filter(fn($role) => $role->name !== 'super_admin');
        }

        return view('dashboard.users.create', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        if ($redirect = checkPermission('users.edit')) {
            return $redirect;
        }

        $rules = [
            'name' => ['required','string','max:255'],
            'email' => ['required','email','unique:users,email,'.$user->id],
            'phone' => ['nullable','string','max:20'],
            'code' => ['nullable','string','max:20','unique:users,code,'.$user->id,'regex:/^[0-9]+$/'],
            'is_active' => ['nullable','boolean'],
            'role' => ['required', 'exists:roles,id'],
        ];

        // Add password validation only if password is provided
        if ($request->filled('password')) {
            $rules['password'] = ['required','confirmed','min:6'];
        }

        $validated = $request->validate($rules);

        // Generate code automatically if not provided
        if (empty($validated['code'])) {
            $validated['code'] = generateUserCode();
        }

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'code' => $validated['code'],
            'is_active' => $request->has('is_active') ? true : false,
        ];

        // Update password only if provided
        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        // Sync role (remove all roles and assign new one)
        $role = Role::findOrFail($validated['role']);
        $user->syncRoles([$role]);

        return redirect()->route('dashboard.users.index')->with('success', 'User updated successfully');
    }

    public function destroy(User $user)
    {
        if ($redirect = checkPermission('users.delete')) {
            return $redirect;
        }

        // Prevent users from deleting themselves
        if ($user->id === Auth::id()) {
            return redirect()->route('dashboard.users.index')->with('error', 'You cannot delete your own account');
        }

        $user->delete();
        return redirect()->route('dashboard.users.index')->with('success', 'User deleted successfully');
    }

    /**
     * Show user profile
     */
    public function profile()
    {
        $user = Auth::user();
        return view('dashboard.users.profile', compact('user'));
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','unique:users,email,'.$user->id],
            'current_password' => ['required'],
            'password' => ['required','confirmed','min:6'],
        ]);

        // Verify current password
        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('dashboard.users.profile')->with('success', 'Profile updated successfully');
    }

    /**
     * Reset user password (only super admin can reset passwords)
     */
    public function resetPassword(Request $request, User $user)
    {
        /** @var \App\Models\User|null $currentUser */
        $currentUser = Auth::user();

        // Only super admin can reset passwords
        if (!$currentUser?->hasRole('super_admin')) {
            return response()->json(['error' => 'Unauthorized. Only super admin can reset passwords.'], 403);
        }

        $validated = $request->validate([
            'password' => ['required','confirmed','min:6'],
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json(['success' => 'Password reset successfully']);
    }
}

