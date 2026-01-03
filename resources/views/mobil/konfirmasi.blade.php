@extends('layouts.app')

@section('title', 'Konfirmasi Sewa')

@section('content')
    <h3>Konfirmasi Sewa</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (isset($konfirmasiData))
    <section id="features-details" class="features-details section">
        <div class="container">
            <div class="row gy-4 justify-content-center features-item">
                <div class="col-lg-10 d-flex align-items-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-box d-flex">
                        <form action="{{ route('konfirmasi') }}" method="POST">
                            @csrf
                            <div class="feature-content">
                                <!-- Detail sewa -->
                                <div class="mb-3">
                                    <label for="tanggal_sewa" style="margin-bottom: 10px;">Tanggal Sewa:</label>
                                    <input type="date" id="tanggal_sewa" name="tanggal_sewa" class="form-control" value="{{ $konfirmasiData['tanggal_sewa'] }}" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="tanggal_kembali" style="margin-bottom: 10px;">Tanggal Kembali:</label>
                                    <input type="date" id="tanggal_kembali" name="tanggal_kembali" class="form-control" value="{{ $konfirmasiData['tanggal_kembali'] }}" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="waktu_pickup" style="margin-bottom: 10px;">Waktu Pick-Up:</label>
                                    <input type="time" id="waktu_pickup" name="waktu_pickup" class="form-control" value="{{ $konfirmasiData['waktu_pickup'] }}" readonly>
                                </div>
                                <div class="mb-3" style="margin-bottom: 10px;">
                                    <label>Total Biaya:</label>
                                    <p>{{ number_format($totalBiaya, 2) }}</p>
                                </div>
                                <div class="mb-3" style="margin-bottom: 10px;">
                                    <label for="pembayaran">Metode Pembayaran:</label>
                                    <select id="pembayaran" name="pembayaran" class="form-control">
                                        <option value="bayar_ditempat">Bayar Ditempat</option>
                                        <option value="qris">QRIS</option>
                                    </select>
                                </div>
                                <div class="button-container">
                                    <button type="submit" class="btn-get-started scrollto">Konfirmasi Pembayaran</button>
                                    <a href="{{ route('mobil') }}" class="btn-get-started scrollto">Kembali</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @else
        <p>Data konfirmasi tidak ditemukan.</p>
    @endif

    <!-- Tambahan -->
    @if (isset($konfirmasiData['pembayaran']) && $konfirmasiData['pembayaran'] === 'qris')
        <img src="{{ asset('assets/img/qr.png') }}" alt="QR Code" class="img-fluid">
    @endif
@endsection
