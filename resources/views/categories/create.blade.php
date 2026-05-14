@extends('admin.layouts.app')
@section('content')
    <h2>Add Categories</h2>

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <input type="text" name="name" placeholder="Category Name">
        <br><br>

        <input type="text" name="slug" placeholder="Slug">
        <br><br>

        <textarea name="description" placeholder="Description" cols="30" rows="10"></textarea>
        <br><br>

        <button type="submit">Save</button>
    </form>
@endsection
