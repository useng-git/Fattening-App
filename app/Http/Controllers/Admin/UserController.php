<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Get search and filter parameters
        $search = $request->get('search');
        $role = $request->get('role');
        $status = $request->get('status');
        
        // Build query
        $users = User::query();
        
        // Apply search
        if ($search) {
            $users->where(function($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        // Apply role filter
        if ($role && in_array($role, ['admin', 'peternak'])) {
            $users->where('role', $role);
        }
        
        // Apply status filter
        if ($status && in_array($status, ['active', 'inactive'])) {
            $users->where('status', $status);
        }
        
        // Exclude current user
        $users->where('id', '!=', auth()->id());
        
        // Paginate results
        $users = $users->latest()->paginate(10);
        
        // Get statistics
        $stats = [
            'total' => User::count(),
            'active' => User::where('status', 'active')->count(),
            'inactive' => User::where('status', 'inactive')->count(),
            'admin' => User::where('role', 'admin')->count(),
            'peternak' => User::where('role', 'peternak')->count(),
        ];
        
        return view('admin.users.index', compact('users', 'stats', 'search', 'role', 'status'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => 'required|in:admin,peternak',
            'status' => 'required|in:active,inactive',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => $request->status,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        // Prevent viewing self
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Tidak dapat melihat data diri sendiri.');
        }
        
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        // Prevent editing self
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Tidak dapat mengedit data diri sendiri.');
        }
        
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        // Prevent updating self
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Tidak dapat mengupdate data diri sendiri.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,peternak',
            'status' => 'required|in:active,inactive',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        $user->update($request->only(['name', 'email', 'role', 'status', 'phone', 'address']));

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        // Prevent deleting self
        if ($user->id === auth()->id()) {
            return redirect()->back()
                ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil dihapus.');
    }

    /**
     * Restore soft deleted user.
     */
    public function restore($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        
        // Prevent restoring self
        if ($user->id === auth()->id()) {
            return redirect()->back()
                ->with('error', 'Tidak dapat merestore data diri sendiri.');
        }
        
        $user->restore();
        
        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil direstore.');
    }

    /**
     * Force delete user.
     */
    public function forceDelete($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        
        // Prevent force deleting self
        if ($user->id === auth()->id()) {
            return redirect()->back()
                ->with('error', 'Tidak dapat menghapus data diri sendiri.');
        }
        
        $user->forceDelete();
        
        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil dihapus permanen.');
    }

    /**
     * Show deleted users.
     */
    public function trashed()
    {
        $users = User::onlyTrashed()->latest()->paginate(10);
        
        return view('admin.users.trashed', compact('users'));
    }

    /**
     * Update user password.
     */
    public function updatePassword(Request $request, User $user)
    {
        // Prevent updating self password
        if ($user->id === auth()->id()) {
            return redirect()->back()
                ->with('error', 'Tidak dapat mengubah password diri sendiri. Gunakan menu profil.');
        }

        $request->validate([
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'Password user berhasil diubah.');
    }
}