<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;
use App\Models\Rent;
use App\Http\Requests\RentStoreRequest;

class MobilController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function mobil()
    {
        $mobils = Product::all();
        return view('mobil.mobil', compact('mobils'));
    }

    public function create_sewa($id)
    {
        session()->put('product_id', $id);

        $mobil = Product::find($id);

        if (!$mobil) {
            return redirect()->route('mobil')->with('error', 'Mobil tidak ditemukan.');
        }

        return view('mobil.sewa', compact('mobil'));
    }

    public function sewa(Request $request)
    {
        // dd($request);

        // Mendapatkan product_id dari session
        $productId = session()->get('product_id');

        // Validasi data yang diterima dari form sewa
        $validatedData = $request->validate([
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_sewa',
            'waktu_pickup' => 'required',
        ]);

        // Cek ketersediaan mobil
        $existingRent = Rent::where('product_id', $productId)
            ->where(function($query) use ($validatedData) {
                $query->whereBetween('tanggal_sewa', [$validatedData['tanggal_sewa'], $validatedData['tanggal_kembali']])
                    ->orWhereBetween('tanggal_kembali', [$validatedData['tanggal_sewa'], $validatedData['tanggal_kembali']]);
            })
            ->exists();

        if ($existingRent) {
            return redirect()->back()->withErrors(['Mobil tidak tersedia untuk tanggal yang dipilih.']);
        }

        // Hitung total biaya dari tanggal sewa dan tanggal kembali
        $hargaMobil = Product::find($productId)->harga;
        $tanggalSewaTimestamp = strtotime($validatedData['tanggal_sewa']);
        $tanggalKembaliTimestamp = strtotime($validatedData['tanggal_kembali']);
        $durasiSewa = ($tanggalKembaliTimestamp - $tanggalSewaTimestamp) / (60 * 60 * 24); // Durasi dalam hari
        $totalBiaya = $hargaMobil * $durasiSewa;

        session()->put('sewa_data', [
            'tanggal_sewa' => $request->tanggal_sewa,
            'tanggal_kembali' => $request->tanggal_kembali,
            'waktu_pickup' => $request->waktu_pickup,
        ]);

        // Menyimpan data yang diterima ke dalam session
        session()->put('sewa_data', $validatedData);
        session()->put('total_biaya', $totalBiaya);

        // Redirect ke halaman konfirmasi
        return redirect()->route('create_konfirmasi');
    }

    public function create_konfirmasi()
    {
        // Ambil product_id dari session
        $productId = session()->get('product_id');

        // Ambil data yang disimpan di session untuk konfirmasi
        $konfirmasiData = session()->get('sewa_data');
        $totalBiaya = session()->get('total_biaya');

        // Pastikan data konfirmasi tersedia
        if (!$konfirmasiData || !$totalBiaya) {
            return redirect()->route('mobil')->with('error', 'Data sewa tidak ditemukan.');
        }

        // Tampilkan halaman konfirmasi dengan data yang diperlukan
        return view('mobil.konfirmasi', compact('konfirmasiData', 'totalBiaya'));
    }

        public function konfirmasi(Request $request)
    {
        $validatedData = $request->validate([
            'pembayaran' => 'required|in:bayar_ditempat,qris',
        ]);

        // Cek apakah 'sewa_data' telah di-set sebelumnya
        if (!session()->has('sewa_data')) {
            return redirect()->route('mobil')->with('error', 'Data sewa tidak ditemukan.');
        }

        // Ambil data konfirmasi dari session
        $konfirmasiData = session()->get('sewa_data');

        // Pastikan kunci 'tanggal_sewa' dan 'tanggal_kembali' ada dalam $konfirmasiData sebelum mengaksesnya
        if (!isset($konfirmasiData['tanggal_sewa']) || !isset($konfirmasiData['tanggal_kembali'])) {
            return redirect()->route('mobil')->with('error', 'Data sewa tidak lengkap.');
        }

        // Ambil product_id dari session
        $productId = session()->get('product_id');
        $totalBiaya = session()->get('total_biaya');

        Rent::create([
            'user_id' => auth()->id(),
            'product_id' => $productId,
            'tanggal_sewa' => $konfirmasiData['tanggal_sewa'],
            'tanggal_kembali' => $konfirmasiData['tanggal_kembali'],
            'waktu_pickup' => $konfirmasiData['waktu_pickup'] ?? null, // Tambahkan pengecekan untuk 'waktu_pickup'
            'pembayaran' => $validatedData['pembayaran'],
            'total' => $totalBiaya,
        ]);

        // Hapus data session yang tidak diperlukan lagi
        session()->forget(['sewa_data', 'total_biaya', 'product_id']);

        // Redirect ke rute 'qris' jika pembayaran adalah QRIS
        if ($validatedData['pembayaran'] === 'qris') {
            // Dapatkan ID transaksi yang baru saja dibuat
            $newRentId = Rent::latest()->first()->id;
        
            // Redirect ke rute 'qris' dengan menyertakan ID transaksi yang baru saja dibuat
            return redirect()->route('qris', ['id' => $newRentId]);
        }        
        return redirect()->route('thankYou');
    }


    public function daftarMobil()
    {
        $mobils = Product::all();
        return view('mobil.mobil', compact('mobils'));
    }

    public function thankYou()
    {
        return view('thankyou');
    }

    public function qris($id)
    {
        try {
            // Ambil data transaksi berdasarkan ID yang diteruskan
            $qris = Rent::findOrFail($id);
            
            // Kemudian, Anda bisa memuat halaman qris.blade.php dan meneruskan data transaksi ke dalamnya
            return view('mobil.qris', compact('qris'));
        } catch (\Exception $e) {
            // Tangani jika transaksi tidak ditemukan
            return redirect()->back()->with('error', 'Transaksi tidak ditemukan.');
        }
    }

    public function uploadBuktiPembayaran(Request $request, $id)
    {
        $validatedData = $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            // Ambil transaksi berdasarkan ID yang diteruskan
            $rent = Rent::findOrFail($id);
            
            // Simpan bukti pembayaran
            $imageName = Str::random(32) . '.' . $request->bukti_pembayaran->getClientOriginalExtension();
            // Simpan gambar di storage
            Storage::disk('public')->put($imageName, file_get_contents($request->bukti_pembayaran));
            
            // Update kolom bukti_pembayaran pada transaksi
            $rent->bukti_pembayaran = $imageName;
            // Tambahkan pembaruan status_pembayaran menjadi 'selesai'
            $rent->status_pembayaran = 'selesai';
            $rent->save();

            // Redirect ke halaman terima kasih
            return redirect()->route('thankYou')->with('success', 'Berhasil mengunggah bukti pembayaran.');
        } catch (\Exception $e) {
            // Tangani kesalahan
            return redirect()->back()->with('error', 'Gagal mengunggah bukti pembayaran.')->withErrors($e->getMessage());
        }
    }
}