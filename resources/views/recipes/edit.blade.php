@extends('layout.form')

@section('title', 'Edit Recipe')

@section('form')
    <img src="https://cdn-icons-png.flaticon.com/512/857/857681.png" alt="Recipe Icon">
    <h2>Edit Recipe</h2>

    <form action="/recipes/{{ $recipe->id }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="name" placeholder="Recipe Name" value="{{ old('name', $recipe->name) }}">
        @error('name')
            <div class="alert">{{ $message }}</div>
        @enderror

        <textarea name="ingredients" placeholder="Ingredients" rows="4">{{ old('ingredients', $recipe->ingredients) }}</textarea>
        @error('ingredients')
            <div class="alert">{{ $message }}</div>
        @enderror

        <textarea name="steps" placeholder="Steps" rows="4">{{ old('steps', $recipe->steps) }}</textarea>
        @error('steps')
            <div class="alert">{{ $message }}</div>
        @enderror

        <button type="submit"><i class="fa-solid fa-save"></i> Update</button>
    </form>
@endsection
