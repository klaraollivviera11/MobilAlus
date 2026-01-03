@extends('layouts.app')

@section('title', 'Daftar Mobil')

@section('content')
<section id="team" class="team">
  <div class="container">
    <div class="page-title" data-aos="fade">
      <div class="container">
        <h1>Daftar Mobil</h1>
      </div>
    </div>
    
    <div class="row" data-aos="fade-left">
      @foreach($mobils as $mobil)
      <div class="col-lg-3 col-md-6 mt-5 mt-md-0">
        <div class="member" data-aos="zoom-in" data-aos-delay="200">
          <div class="img-fluid square-img" style="background-image: url({{ asset('storage/'.$mobil->image) }})"></div>
          <div class="member-info">
            <h4>{{ $mobil->name }}</h4>
            <span>
              <i class="bi bi-person-fill"></i> {{ $mobil->capacity }}
              <i class="bi-calendar"></i> {{ $mobil->year }}
              <i class="ri-car-fill"></i> {{ $mobil->type }}
            </span>
            <p>Rp{{ number_format($mobil->harga, 0, '', '.') }}</p>
            <div class="text-center text-lg-start">
            <form action="{{ route('create_sewa', ['id' => $mobil->id]) }}">
                @csrf
                <button type="submit" class="btn-get-started scrollto">Sewa Sekarang</button>
            </form>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endsection