@extends('layout.form')

@section('title', 'Recipe Details')

@section('form')
    <img src="https://cdn-icons-png.flaticon.com/512/857/857681.png" alt="Recipe Icon">
    <h2>Recipe Details</h2>

    <div class="details-box">
        <p><strong>ID:</strong> {{ $recipe->id }}</p>
        <p><strong>Name:</strong> {{ $recipe->name }}</p>
        <p><strong>Ingredients:</strong> {{ $recipe->ingredients }}</p>
        <p><strong>Steps:</strong> {{ $recipe->steps }}</p>
    </div>

    <div class="actions">
        <a href="{{ route('recipes.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
        <a href="{{ route('recipes.edit', $recipe) }}" class="btn btn-warning">
            <i class="fa-solid fa-pen"></i> Edit
        </a>
    </div>

    <style>
        .details-box {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 6px;
            box-shadow: 0 0 5px #ccc;
            margin-top: 15px;
        }
        .details-box p {
            margin: 8px 0;
            font-size: 15px;
        }
        .actions {
            margin-top: 15px;
            display: flex;
            gap: 10px;
        }
        .btn {
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-size: 14px;
        }
        .btn-secondary {
            background-color: #6c757d;
        }
        .btn-warning {
            background-color: #ffc107;
            color: black;
        }
        .btn:hover {
            opacity: 0.9;
        }
    </style>
@endsection
