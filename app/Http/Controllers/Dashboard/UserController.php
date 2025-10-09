<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Enums\UserType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate();
        return view('dashboard.users.index', compact('users'));
    }

    public function create()
    {
        $userTypes = UserType::cases();
        // Hide SUPER_ADMIN option unless current user is SUPER_ADMIN
        /** @var \App\Models\User|null $currentUser */
        $currentUser = Auth::user();
        if (!$currentUser?->isSuperAdmin()) {
            $userTypes = array_filter($userTypes, fn($type) => $type !== UserType::SUPER_ADMIN);
        }
        
        return view('dashboard.users.create', compact('userTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','unique:users,email'],
            'type' => ['required', 'in:' . implode(',', array_map(fn($type) => $type->value, UserType::cases()))],
        ]);

        // Set default password for new users
        $validated['password'] = bcrypt('password123');

        $user = User::create($validated);

        return redirect()->route('dashboard.users.index')->with('success', 'User created successfully');
    }

    public function show(User $user)
    {
        return view('dashboard.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $userTypes = UserType::cases();
        // Hide SUPER_ADMIN option unless current user is SUPER_ADMIN
        /** @var \App\Models\User|null $currentUser */
        $currentUser = Auth::user();
        if (!$currentUser?->isSuperAdmin()) {
            $userTypes = array_filter($userTypes, fn($type) => $type !== UserType::SUPER_ADMIN);
        }
        
        return view('dashboard.users.create', compact('user', 'userTypes'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','unique:users,email,'.$user->id],
            'type' => ['required', 'in:' . implode(',', array_map(fn($type) => $type->value, UserType::cases()))],
        ]);

        $user->update($validated);

        return redirect()->route('dashboard.users.index')->with('success', 'User updated successfully');
    }

    public function destroy(User $user)
    {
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
     * Reset user password (Super Admin only)
     */
    public function resetPassword(Request $request, User $user)
    {
        // Only super admin can reset passwords
        /** @var \App\Models\User|null $currentUser */
        $currentUser = Auth::user();
        if (!$currentUser?->isSuperAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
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

