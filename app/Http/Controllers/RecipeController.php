<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;
use App\Http\Requests\RecipeRequest;
use App\Http\Controllers\RecipeController;


class RecipeController extends Controller
{
    public function index()
    {
        $recipes = Recipe::all();
        return view('recipes.index', ['recipes' => $recipes]);
    }

    public function show($id)
    {
        
        $recipe =Recipe::find($id);
        return view('recipes.show', ['recipe' => $recipe]);
    }

    public function create()
    {
        return view('recipes.create');
    }

    public function store(RecipeRequest $request)
    {
        Recipe::create($request->all());
        return "Store Done";
    }

    public function edit($id)
    {
        $recipe = Recipe::find($id);
        return view('recipes.edit', ['recipe' => $recipe]);
    }

    public function update(RecipeRequest $request, $id)
    {
        $recipe = Recipe::find($id);
        $recipe->update($request->all());

        return "Update Done";
    }

    public function destroy($id)
    {
        $recipe = Recipe::find($id);
        $recipe->delete();
        return "Delete Done";
    }
}
