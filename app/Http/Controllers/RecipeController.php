<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class RecipeController extends Controller
{
    public function index() {

        $recipes = auth()->user()->role === 'admin' ? Recipe::all() : auth()->user()->recipes;

        return view('recipe.index', compact('recipes'));
    }

    public function create() {

        return view('recipe.create');
    }

    public function store(Request $request) {

        $recipe = auth()->user()->recipes()->create($request->validate($this->rules()));

        return redirect()->route('recipes.index')->with('success', "Recipe {$recipe->name} created successfully");
    }

    public function show(Recipe $recipe) {

        Gate::authorize('manage-recipe', $recipe);

        return view ('recipe.show', compact('recipe'));
    }

    public function edit(Recipe $recipe) {
        Gate::authorize('manage-recipe', $recipe);
        
        return view ('recipe.edit', compact('recipe'));
    }

    public function update (Recipe $recipe, Request $request) {
        Gate::authorize('manage-recipe', $recipe);

        $recipe->update($request->validate($this->rules()));

        return redirect()->route('recipe.show', $recipe)->with('success', 'Recipe updated successfully');
    }

    public function destroy(Request $request, Recipe $recipe) {
        Gate::authorize('manage-recipe', $recipe);

        $recipe->delete();

        return redirect()->route('recipe.index')->with('success', 'Recipe deleted successfully');
    }

    private function rules():array {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'ingredients' => 'required|string',
            'instructions' => 'required|string',
            'cooking_time' => 'required|integer|min:1',
            'difficulty' => 'required|in:easy,medium,hard',
            'image' => 'required|image|max:2048'
        ];
    }
}
