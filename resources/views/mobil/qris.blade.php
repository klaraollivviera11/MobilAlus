@extends('layouts.app')

@section('title', 'QRIS Pembayaran')

@section('content')
<section id="features-details" class="features-details section">
        <div class="container">
            <div class="row gy-4 justify-content-center features-item">
                <div class="col-lg-10 d-flex align-items-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-box d-flex">
                        <h3>QRIS Pembayaran</h3>
                        <img src="{{ asset('assets/img/qris.png') }}" class="img-fluid animated" alt="" style="margin-bottom: 10px;">
                        <!-- Tambahkan instruksi pembayaran QRIS di sini -->
                        <form action="{{ route('upload_bukti_pembayaran', ['id' => $qris->id]) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group" style="margin-bottom: 10px;">
                                <label for="bukti_pembayaran" style="margin-bottom: 10px;">Upload Bukti Pembayaran:</label>
                                <input type="file" class="form-control" id="bukti_pembayaran" name="bukti_pembayaran">
                            </div>
                            <button type="submit" class="btn btn-primary">Upload</button>
                        </form>
                        </div>
                </div>
            </div>
        </div>
    </section>
@endsection
