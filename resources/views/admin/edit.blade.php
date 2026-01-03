@extends('layouts.admin')

@section('content')
    <h1>Edit Car</h1>
    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="{{ $product->name }}"><br>

        <label for="image">Image:</label>
        <input type="file" id="image" name="image"><br>

        <label for="capacity">Capacity:</label>
        <input type="text" id="capacity" name="capacity" value="{{ $product->capacity }}"><br>

        <label for="type">Type:</label>
        <input type="text" id="type" name="type" value="{{ $product->type }}"><br>

        <label for="year">Year:</label>
        <input type="text" id="year" name="year" value="{{ $product->year }}"><br>

        <label for="harga">Harga:</label>
        <input type="text" id="harga" name="harga" value="{{ $product->harga }}"><br>

        <button type="submit">Update Car</button>
    </form>
@endsection
