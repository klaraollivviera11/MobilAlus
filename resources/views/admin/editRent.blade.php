@extends('layouts.admin')

@section('content')
    <h1>Edit Rent</h1>
    <form action="{{ route('admin.rents.update', $rent->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label for="user">User:</label>
            <input type="text" id="user" name="user" value="{{ $rent->user->name }}" readonly>
        </div>
        <div>
            <label for="car">Car:</label>
            <input type="text" id="car" name="car" value="{{ $rent->product_id }}" readonly>
        </div>
        <div>
            <label for="rent_date">Rent Date:</label>
            <input type="date" id="rent_date" name="rent_date" value="{{ $rent->tanggal_sewa }}">
        </div>
        <div>
            <label for="return_date">Return Date:</label>
            <input type="date" id="return_date" name="return_date" value="{{ $rent->tanggal_kembali }}">
        </div>
        <div>
            <label for="payment_status">Payment Status:</label>
            <select id="payment_status" name="status_pembayaran">
                <option value="proses" {{ $rent->status_pembayaran == 'proses' ? 'selected' : '' }}>Proses</option>
                <option value="selesai" {{ $rent->status_pembayaran == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>
        <div>
            <label for="rent_status">Rent Status:</label>
            <select id="rent_status" name="status_sewa">
                <option value="proses" {{ $rent->status_sewa == 'proses' ? 'selected' : '' }}>Proses</option>
                <option value="selesai" {{ $rent->status_sewa == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>
        <button type="submit">Update</button>
    </form>
@endsection
