<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RentStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if ($this->isMethod('post')) {
            return [
                'nama_lengkap' => 'required|string|max:255',
                'nomor_telepon' => 'required|string|max:15',
                'alamat_lengkap' => 'required|string|max:255',
                'ktp' => 'required|string|max:255',
                'sim' => 'required|string|max:255',
                'tanggal_sewa' => 'required|date',
                'tanggal_kembali' => 'required|date',
                'waktu_pickup' => 'required|date_format:H:i',
                'total' => 'required|numeric',
                'pembayaran' => 'required|string|max:255',
                'status_pembayaran' => 'required|string|max:255',
                'status_sewa' => 'required|string|max:255',
            ];
        } else {
            return [
                'nama_lengkap' => 'required|string|max:255',
                'nomor_telepon' => 'required|string|max:15',
                'alamat_lengkap' => 'required|string|max:255',
                'ktp' => 'required|string|max:255',
                'sim' => 'required|string|max:255',
                'tanggal_sewa' => 'required|date',
                'tanggal_kembali' => 'required|date',
                'waktu_pickup' => 'required|date_format:H:i',
                'total' => 'required|numeric',
                'pembayaran' => 'required|string|max:255',
                'status_pembayaran' => 'required|string|max:255',
                'status_sewa' => 'required|string|max:255',
            ];
        }
    }

    public function messages()
    {
        if ($this->isMethod('post')) {
            return [
                'nama_lengkap.required' => 'Nama lengkap harus diisi!',
                'nomor_telepon.required' => 'Nomor telepon harus diisi!',
                'alamat_lengkap.required' => 'Alamat lengkap harus diisi!',
                'ktp.required' => 'Nomor KTP harus diisi!',
                'sim.required' => 'Nomor SIM harus diisi!',
                'tanggal_sewa.required' => 'Tanggal sewa harus diisi!',
                'tanggal_kembali.required' => 'Tanggal kembali harus diisi!',
                'waktu_pickup.required' => 'Waktu pickup harus diisi!',
                'total.required' => 'Total harus diisi!',
                'pembayaran.required' => 'Metode pembayaran harus diisi!',
                'status_pembayaran.required' => 'Status pembayaran harus diisi!',
                'status_sewa.required' => 'Status sewa harus diisi!',
            ];
        } else {
            return [
                'nama_lengkap.required' => 'Nama lengkap harus diisi!',
                'nomor_telepon.required' => 'Nomor telepon harus diisi!',
                'alamat_lengkap.required' => 'Alamat lengkap harus diisi!',
                'ktp.required' => 'Nomor KTP harus diisi!',
                'sim.required' => 'Nomor SIM harus diisi!',
                'tanggal_sewa.required' => 'Tanggal sewa harus diisi!',
                'tanggal_kembali.required' => 'Tanggal kembali harus diisi!',
                'waktu_pickup.required' => 'Waktu pickup harus diisi!',
                'total.required' => 'Total harus diisi!',
                'pembayaran.required' => 'Metode pembayaran harus diisi!',
                'status_pembayaran.required' => 'Status pembayaran harus diisi!',
                'status_sewa.required' => 'Status sewa harus diisi!',
            ];
        }
    }
}
