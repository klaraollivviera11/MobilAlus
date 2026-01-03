<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rent;
use Illuminate\Support\Facades\Auth; // Tambahkan ini

class ProfileController extends Controller
{
    public function profile()
    {
        $user = auth()->user();
        $rentedCars = Rent::where('user_id', $user->id)->with('product')->get();

        return view('profile.index', compact('user', 'rentedCars'));
    }

    public function edit()
    {
        return view('profile.edit');
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'telepon' => 'required|string|max:20',
        ]);

        $user->update($request->all());

        return redirect()->route('home')->with('success', 'Profile updated successfully.');
    }
}
