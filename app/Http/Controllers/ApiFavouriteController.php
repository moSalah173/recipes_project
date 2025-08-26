<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favourite;
use App\Http\Requests\FavouriteRequest;
use App\Http\Controllers\ApiFavouriteController;

class ApiFavouriteController extends Controller
{
    public function index()
    {
        return response()->json(Favourite::all());
    }

    public function store(FavouriteRequest $request)
    {
        Favourite::create([
            'device_id' => $request->device_id,
            'recipe_id' => $request->recipe_id
        ]);

        return response()->json('Store Done');
    }

    public function destroy($recipe_id, FavouriteRequest $request)
    {
        $favourite = Favourite::where('device_id', $request->device_id)
            ->where('recipe_id', $recipe_id)
            ->first();

        return response()->json("delete done");
    }
}
