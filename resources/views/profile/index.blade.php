<!-- profile.blade.php -->
@extends('layouts.app')

@section('content')
<section id="profile" class="profile">
  <div class="container" data-aos="fade-up">
    <div class="section-title" style="padding-top: 50px;">
      <h2>Profile</h2>
    </div>
    <div class="row">
      <div class="col-lg-8">
        <div class="profile-info" style="margin-bottom: 50px;">
          <h3>{{ $user->name }}</h3>
          <p><strong>Email:</strong> {{ $user->email }}</p>
          <p><strong>Telepon:</strong> {{ $user->telepon }}</p> <!-- Add phone number -->
          <a href="{{ route('profile.edit') }}" class="btn btn-primary">Edit Profile</a> <!-- Add edit button -->
        </div>
        <div class="rented-cars">
          <h3>Rented Cars</h3>
          <table class="table">
            <thead>
              <tr>
                <th>Car Name</th>
                <th>Model</th>
                <th>Tahun</th>
                <th>Status Pembayaran</th>
                <th>Status Sewa</th>
                <th>Tanggal Penyewaan</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($rentedCars as $rentedCar)
              <tr>
                <td>{{ $rentedCar->product->name }}</td>
                <td>{{ $rentedCar->product->type }}</td>
                <td>{{ $rentedCar->product->year }}</td>
                <td>{{ $rentedCar->status_pembayaran }}</td> <!-- Menggunakan status_pembayaran dari model Rent -->
                <td>{{ $rentedCar->status_sewa }}</td> <!-- Menggunakan status_sewa dari model Rent -->
                <td>{{ $rentedCar->created_at }}</td>
                <td>
                  @if ($rentedCar->status_pembayaran == 'proses' && $rentedCar->status_sewa != 'canceled')
                    <div class="d-flex align-items-center">
                      @if ($rentedCar->pembayaran == 'qris')
                        <a href="{{ route('qris', $rentedCar->id) }}" class="btn btn-primary btn-sm">Bayar</a>
                      @endif
                      <form action="{{ route('rent.cancel', $rentedCar->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to cancel this rental?');">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-danger btn-sm ml-2">Cancel</button>
                      </form>
                    </div>
                  @endif
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection