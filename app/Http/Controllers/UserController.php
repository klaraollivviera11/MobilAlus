<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        // Ambil semua pengguna yang memiliki tipe user
        $users = User::where('type', 0)->get();
        
        // Tampilkan halaman dengan daftar pengguna
        return view('admin.users', compact('users'));
    }
}
