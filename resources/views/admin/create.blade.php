@extends('layouts.admin')

@section('content')
    <h1>Add New Car</h1>
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="name">Name:</label>
        <input type="text" id="name" name="name"><br>

        <label for="image">Image:</label>
        <input type="file" id="image" name="image"><br>

        <label for="capacity">Capacity:</label>
        <input type="text" id="capacity" name="capacity"><br>

        <label for="type">Type:</label>
        <input type="text" id="type" name="type"><br>

        <label for="year">Year:</label>
        <input type="text" id="year" name="year"><br>

        <label for="harga">Harga:</label>
        <input type="text" id="harga" name="harga"><br>

        <button type="submit">Add Car</button>
    </form>
@endsection
