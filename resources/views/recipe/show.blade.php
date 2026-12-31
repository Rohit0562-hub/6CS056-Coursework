<x-layouts.app title="Recipe Details">
    <h1>Recipe Details</h1>

    <p>
        <strong>ID:</strong>
        {{ $recipe->id }}
    </p>

    <p>
        <strong>Title:</strong>
        {{ $recipe->title }}
    </p>

    <p>
        <strong>Description:</strong>
        {{ $recipe->description }}
    </p>

    <p>
        <strong>Ingredients:</strong>
        {{ $recipe->ingredients }}
    </p>

    <p>
        <strong>Instructions:</strong>
        {{ $recipe->instructions }}
    </p>

    <p>
        <strong>Cooking-Time:</strong>
        {{ $recipe->cooking_time }}
    </p>

    <p>
        <strong>Difficulty:</strong>
        {{ $recipe->difficulty }}
    </p>

    <p>
        <strong>Image:</strong>
        @if($recipe->image)
            <img src="{{ asset('storage/' . $recipe->image) }}"
                 alt="{{ $recipe->title }}"
                 class="recipe-image">
        @endif
    </p>

    <a href="{{ route('recipe.edit', $recipe) }}" class="btn">Edit Recipe</a>

    <a href="{{ route('recipe.index') }}">Back to recipes</a>
</x-layouts.app>