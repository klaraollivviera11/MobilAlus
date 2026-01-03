@extends('layouts.app')

@section('title', 'Home Page')

@section('content')

<!-- Features Details Section -->
<section id="features-details" class="features-details section">

  <div class="container">

    <div class="row gy-4 justify-content-center features-item">

      <div class="col-lg-10 d-flex align-items-center" data-aos="fade-up" data-aos-delay="100">
        <div class="feature-box d-flex">
          <div class="feature-content">
            <h3>Form Sewa</h3>
            <div class="mb-3">
              <label for="nama">Nama Lengkap</label>
              <input type="text" name="nama" id="nama" class="form-control" required>
            </div>
            <div class="mb-3">
              <label for="telepon">Nomor Telepon</label>
              <input type="text" name="telepon" id="telepon" class="form-control" required>
            </div>
            <div class="mb-3">
              <label for="alamat">Alamat Lengkap</label>
              <input type="text" name="alamat" id="alamat" class="form-control" required>
            </div>
            <div class="mb-3">
              <label for="ktp">Nomor KTP</label>
              <input type="text" name="ktp" id="ktp" class="form-control" required>
            </div>
            <div class="mb-3">
              <label for="sim">SIM</label>
              <input type="text" name="sim" id="sim" class="form-control" required>
            </div>
            <!-- <ul>
              <li><i class="bi bi-cash"></i> Harga : Rp300.000,-</li>
            </ul> -->
            <div class="text-center text-lg-start">
                <a href="{{ route('konfirmasi') }}" class="btn-get-started scrollto">Lanjutkan</a>
            </div>
          </div>
        </div>
      </div>

    </div><!-- Features Item -->

  </div>

</section><!-- /Features Details Section -->

@endsection