@extends('layouts.app')

@section('title', 'Sewa Mobil')

@section('content')]
    @if (isset($mobil))
    <section id="features-details" class="features-details section">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="container">
            <div class="row gy-4 justify-content-center features-item">
                <div class="col-lg-10 d-flex align-items-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-box d-flex">
                        <form action="{{ route('sewa') }}" method="POST">
                            @csrf
                            <!-- Detail mobil -->
                            <div class="feature-image">
                                <h4>{{ $mobil->name }}</h4>
                            </div>

                            <div class="mb-3">
                                <label for="tanggal_sewa" style="margin-bottom: 10px;">Tanggal Sewa:</label>
                                <input type="date" id="tanggal_sewa" name="tanggal_sewa" class="form-control half-width" required>
                            </div>
                            <div class="mb-3">
                                <label for="tanggal_kembali" style="margin-bottom: 10px;">Tanggal Kembali:</label>
                                <input type="date" id="tanggal_kembali" name="tanggal_kembali" class="form-control half-width" required>
                            </div>
                            <div class="mb-3">
                                <label for="waktu_pickup" style="margin-bottom: 10px;">Waktu Pick-Up:</label>
                                <input type="time" id="waktu_pickup" name="waktu_pickup" class="form-control half-width" required>
                            </div>

                                <div class="button-container">
                                    <button type="submit" class="btn-get-started scrollto">Lanjut</button>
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
        <p>Mobil tidak ditemukan.</p>
    @endif
@endsection
