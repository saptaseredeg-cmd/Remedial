<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller {
    // Dashboard
    public function index() {
        $users = User::where('role', 'pelanggan')->orWhere('role', 'karyawan')->count();
        $totalUsers = User::count();
        return view('admin.dashboard', compact('users', 'totalUsers'));
    }

    // User Management (CRUD untuk pelanggan dan karyawan saja, TIDAK bisa CRUD owner)
    public function users() {
        $users = User::where('role', '!=', 'owner')->get();
        return view('admin.users.index', compact('users'));
    }

    public function createUser() {
        return view('admin.users.create');
    }

    public function storeUser(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:pelanggan,karyawan'
        ]);

        $validated['password'] = bcrypt($validated['password']);
        User::create($validated);

        return redirect()->route('admin.users')->with('success', 'User berhasil ditambahkan');
    }

    public function editUser(User $user) {
        // Jangan bisa edit owner
        if ($user->role === 'owner') {
            return redirect()->route('admin.users')->with('error', 'Tidak bisa mengedit owner');
        }
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user) {
        // Jangan bisa edit owner
        if ($user->role === 'owner') {
            return redirect()->route('admin.users')->with('error', 'Tidak bisa mengedit owner');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:pelanggan,karyawan'
        ]);

        if ($request->filled('password')) {
            $validated['password'] = bcrypt($request->password);
        }

        $user->update($validated);

        return redirect()->route('admin.users')->with('success', 'User berhasil diperbarui');
    }

    public function deleteUser(User $user) {
        // Jangan bisa hapus owner
        if ($user->role === 'owner') {
            return redirect()->route('admin.users')->with('error', 'Tidak bisa menghapus owner');
        }

        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User berhasil dihapus');
    }
}
