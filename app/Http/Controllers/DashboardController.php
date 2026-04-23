<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    $role = auth()->user()->role;

    return match($role) {
        'owner' => redirect()->route('owner.dashboard'),
        'admin' => redirect()->route('admin.dashboard'),
        'karyawan' => redirect()->route('karyawan.dashboard'),
        'pelanggan' => redirect()->route('pelanggan.dashboard'),
        default => abort(403, 'Role tidak terdefinisi'),
    };
}
}
