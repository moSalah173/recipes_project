@extends('layout.form')

@section('title', 'Add New Recipe')

@section('form')
    <img src="https://cdn-icons-png.flaticon.com/512/857/857681.png" alt="Recipe Icon">
    <h2>Add New Recipe</h2>

    <form action="/recipes" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Recipe Name" value="{{ old('name') }}">
        @error('name')
            <div class="alert">{{ $message }}</div>
        @enderror

        <textarea name="ingredients" placeholder="Ingredients" rows="4">{{ old('ingredients') }}</textarea>
        @error('ingredients')
            <div class="alert">{{ $message }}</div>
        @enderror

        <textarea name="steps" placeholder="Steps" rows="4">{{ old('steps') }}</textarea>
        @error('steps')
            <div class="alert">{{ $message }}</div>
        @enderror

        <button type="submit">+ Save</button>
    </form>
@endsection
