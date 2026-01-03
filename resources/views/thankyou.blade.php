@extends('layouts.app')

@section('title', 'Terima Kasih')

@section('content')
    <div class="container text-center mt-5" style="margin-top: 300px; margin-bottom: 100px; padding: 200px;">
        <h1>Terima Kasih!</h1>
        <p>Terima kasih telah menggunakan layanan kami!</p>
        <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Beranda</a>
    </div>
@endsection
