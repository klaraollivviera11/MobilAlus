@extends('layouts.admin')

@section('content')
    <h1>Cars</h1>
    <a href="{{ route('products.create') }}">Add New Car</a>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Image</th>
                <th>Capacity</th>
                <th>Type</th>
                <th>Year</th>
                <th>Harga</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td><img src="{{ asset('storage/' . $product->image) }}" alt="Product Image" style="width: 100px; height: auto;"></td>
                    <td>{{ $product->capacity }}</td>
                    <td>{{ $product->type }}</td>
                    <td>{{ $product->year }}</td>
                    <td>Rp{{ number_format($product->harga, 2, ',', '.') }}</td> <!-- Memformat harga dengan Rupiah -->
                    <td>
                        <a href="{{ route('products.edit', $product->id) }}">Edit</a>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
