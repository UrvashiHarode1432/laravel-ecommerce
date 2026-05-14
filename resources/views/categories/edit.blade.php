@extends('admin.layouts.app')
@section('content')
    <h2>Edit Category</h2>

    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('put')

        <input type="text" name="name" value="{{ $category->name }}" placeholder="Category Name">
        <br><br>

        <input type="text" name="slug" value="{{ $category->slug }}" placeholder="Slug">
        <br><br>

        <textarea name="description" placeholder="Description" cols="30" rows="10">{{ $category->description }}</textarea>
        <br><br>

        <button type="submit">Update</button>
    </form>
@endsection
