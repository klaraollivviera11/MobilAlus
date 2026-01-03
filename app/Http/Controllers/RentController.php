<?php

namespace App\Http\Controllers;

use App\Models\Rent;
use Illuminate\Http\Request;
use App\Http\Requests\RentStoreRequest;
use Illuminate\Support\Str;

class RentController extends Controller
{
    public function index()
    {
        // Ambil semua data sewa
        $rents = Rent::all();

        // Return view dengan data sewa
        return view('admin.rents', compact('rents'));
    }

    public function create()
    {
        return view('rent.create');
    }

    public function store(Request $request)
    {
        try {
            // Simpan data rental baru ke dalam basis data
            Rent::create([
                'user_id' => auth()->id(), // ID pengguna yang sedang login
                'nama_lengkap' => $request->nama_lengkap,
                'tanggal_sewa' => $request->tanggal_sewa,
                'tanggal_kembali' => $request->tanggal_kembali,
                'waktu_pickup' => $request->waktu_pickup,
                'total' => $request->total,
                'pembayaran' => $request->pembayaran,
                'status_pembayaran' => $request->status_pembayaran,
                'status_sewa' => $request->status_sewa,
            ]);

            // Redirect ke halaman index atau halaman lainnya
            return redirect()->route('rent.index')->with('success', 'Rental added successfully.');
        } catch (\Exception $e) {
            // Handle exception
            return redirect()->back()->with('error', 'Something went wrong!')->withErrors($e->getMessage());
        }
    }

    public function show($id)
    {
        $rent = Rent::findOrFail($id);
        return view('rent.show', compact('rent'));
    }

    // Method untuk menampilkan form edit rental
    public function edit($id)
    {
        $rent = Rent::findOrFail($id);
        return view('admin.editRent', compact('rent'));
    }

    // Method untuk menyimpan perubahan pada rental
    public function update(Request $request, $id)
    {
        // Validate incoming request
        $request->validate([
            'rent_date' => 'required|date',
            'return_date' => 'required|date',
            'status_pembayaran' => 'required',
            'status_sewa' => 'required',
        ]);

        try {
            // Find rental by id
            $rental = Rent::findOrFail($id);

            // Update rental data
            $rental->update([
                'tanggal_sewa' => $request->rent_date,
                'tanggal_kembali' => $request->return_date,
                'status_pembayaran' => $request->status_pembayaran,
                'status_sewa' => $request->status_sewa,
            ]);

            // Redirect to index or show success message
            return redirect()->route('admin.rents')->with('success', 'Rental updated successfully.');
        } catch (\Exception $e) {
            // Handle exception
            return redirect()->back()->with('error', 'Something went wrong!')->withErrors($e->getMessage());
        }
    }

    // Method untuk menghapus rental
    public function destroy($id)
    {
        try {
            // Find rental by id
            $rental = Rent::findOrFail($id);

            // Delete rental
            $rental->delete();

            // Return success message
            return redirect()->route('rent.index')->with('success', 'Rental deleted successfully.');
        } catch (\Exception $e) {
            // Handle exception
            return redirect()->back()->with('error', 'Something went wrong!')->withErrors($e->getMessage());
        }
    }

    public function cancel($id)
    {
        try {
            // Temukan sewa berdasarkan ID
            $rent = Rent::findOrFail($id);

            // Cek jika status pembayaran masih "proses"
            if ($rent->status_pembayaran == 'proses') {
                // Ubah status pembayaran dan status sewa menjadi "canceled"
                $rent->status_pembayaran = 'canceled';
                $rent->status_sewa = 'canceled';

                // Ubah tanggal sewa dan tanggal kembali menjadi null
                $rent->tanggal_sewa = NULL;
                $rent->tanggal_kembali = NULL;

                // Simpan perubahan
                $rent->save();

                // Redirect ke halaman profil dengan pesan sukses
                return redirect()->route('profile')->with('success', 'Rental canceled successfully.');
            } else {
                // Redirect ke halaman profil dengan pesan error jika status pembayaran sudah selesai
                return redirect()->route('profile')->with('error', 'Cannot cancel rental with completed payment.');
            }
        } catch (\Exception $e) {
            // Tangani exception
            return redirect()->back()->with('error', 'Something went wrong!')->withErrors($e->getMessage());
        }
    }
}
