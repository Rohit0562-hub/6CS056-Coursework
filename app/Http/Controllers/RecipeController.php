<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;
use Illuminate\Support\Facades\Gate;

class RecipeController extends Controller
{
    public function index() {

        $recipes = auth()->user()->role === 'admin' ? Recipe::with('user')->latest()->get() : auth()->user()->recipes;

        return view('recipe.index', compact('recipes'));
    }

    public function create() {

        return view('recipe.create');
    }

    public function store(Request $request) {

        $validated = $request->validate($this->rules());
        if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')->store('recipes', 'public');
    }

        $recipe = auth()->user()->recipes()->create($validated);

        return redirect()->route('recipe.index')->with('success', "Recipe {$recipe->title} created successfully");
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

        $validated = $request->validate($this->rules());

        if ($request->hasFile('image')){
            $validated['image'] = $request->file('image')->store('recipes', 'public');
        } else {
            unset($validated['image']);
        }

        $recipe->update($validated);

        return redirect()->route('recipe.show', $recipe)->with('success', 'Recipe updated successfully');
    }

    public function destroy(Recipe $recipe) {
        Gate::authorize('manage-recipe', $recipe);

        $recipe->delete();

        return redirect()->route('recipe.index')->with('success', 'Recipe deleted successfully');
    }

    public function data(Request $request) {
        $searchTerm = $request->input('search', '');

        $page = max(1, (int) $request->input('page', 1));
        $perPage = 5;

        if(auth()->user()->role === 'admin') {
            $query = Recipe::with('user')->latest();
        } else {
            $query = auth()->user()->recipes()->latest();
        }

        if ($searchTerm !== '') {
            $query->where('title', 'like', "%{$searchTerm}%");
        }

        $recipes = $query->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'pagination' => [
                'current_page' => $recipes->currentPage(),
                'per_page' => $perPage,
                'total' => $recipes->total(),
                'last_page' => $recipes->lastPage(),
            ],
            'html' => view('recipe.partials.results', ['recipes' => $recipes])->render(),
        ]);
    }

    private function rules():array {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'ingredients' => 'required|string',
            'instructions' => 'required|string',
            'cooking_time' => 'required|integer|min:1',
            'difficulty' => 'required|in:easy,medium,hard',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ];
    }
}
