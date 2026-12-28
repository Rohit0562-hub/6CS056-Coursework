<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;
use Illuminate\Support\Facades\Auth;

class RecipeController extends Controller
{
    public function index() {
        $recipes = Recipe::with('user')->latest()->get();

        return view ('recipes.index', compact('recipes'));
    }

    public function create() {
        return view('recipes.create');
    }

    public function store(Request $request) {
        
    }
}
