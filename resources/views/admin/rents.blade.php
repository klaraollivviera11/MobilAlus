@extends('layouts.admin')

@section('content')
    <h1>Rents</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Car</th>
                <th>Rent Date</th>
                <th>Return Date</th>
                <th>Status Pembayaran</th>
                <th>Status Sewa</th>
                <th>Pembayaran</th> <!-- Add a column for payment status -->
                <th>Bukti Pembayaran</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rents as $rent)
                <tr>
                    <td>{{ $rent->id }}</td>
                    <td>{{ $rent->user->name }}</td>
                    <td>{{ $rent->product_id }}</td>
                    <td>{{ $rent->tanggal_sewa }}</td>
                    <td>{{ $rent->tanggal_kembali }}</td>
                    <td>{{ $rent->status_pembayaran }}</td>
                    <td>{{ $rent->status_sewa }}</td>
                    <td>{{ $rent->pembayaran }}</td> <!-- Display payment status -->
                    <td>
                        @if($rent->bukti_pembayaran)
                            <img src="{{ asset('storage/' . $rent->bukti_pembayaran) }}" alt="Bukti Pembayaran" style="width: 100px; height: auto;">
                        @else
                            Tidak Ada
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.rents.edit', $rent->id) }}">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
