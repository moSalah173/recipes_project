@extends('layout.form')

@section('title', 'Recipes List')

@section('form')
    <div class="header-icon">
        <img src="https://cdn-icons-png.flaticon.com/512/857/857681.png" alt="Recipe Icon">
        <h2>All Recipes</h2>
    </div>

    <a href="{{ route('recipes.create') }}" class="btn btn-success">
        <i class="fa-solid fa-plus"></i> Add New Recipe
    </a>

    <table class="recipe-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($recipes as $recipe)
                <tr>
                    <td>{{ $recipe->id }}</td>
                    <td>{{ $recipe->name }}</td>
                    <td>
                        <a href="{{ route('recipes.show', $recipe) }}" class="btn btn-info">
                            <i class="fa-solid fa-eye"></i> View
                        </a>
                        <a href="{{ route('recipes.edit', $recipe) }}" class="btn btn-warning">
                            <i class="fa-solid fa-pen"></i> Edit
                        </a>
                        <form action="{{ route('recipes.destroy', $recipe) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">
                                <i class="fa-solid fa-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="text-align:center;">No recipes found</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <style>
        .header-icon {
            text-align: center;
            margin-bottom: 15px;
        }
        .header-icon img {
            width: 60px;
            height: 60px;
            display: block;
            margin: 0 auto 8px;
        }
        .header-icon h2 {
            margin: 0;
            color: #333;
        }
        .btn {
            padding: 6px 10px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-size: 13px;
            display: inline-block;
        }
        .btn-success { background-color: #28a745; margin-bottom: 10px; }
        .btn-info { background-color: #17a2b8; }
        .btn-warning { background-color: #ffc107; color: black; }
        .btn-danger { background-color: #dc3545; border: none; cursor: pointer; }
        .btn:hover { opacity: 0.9; }

        .recipe-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .recipe-table th, .recipe-table td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }
        .recipe-table th {
            background-color: #f4f4f4;
        }
    </style>
@endsection


