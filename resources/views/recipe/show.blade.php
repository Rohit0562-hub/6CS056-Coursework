<x-layouts.app title="Recipe Details">

    <div class="recipe-details-container">

        <a href="{{ route('recipe.index') }}" class="back-link">
            &larr; Back to Recipes
        </a>

        <div class="recipe-details-card">
            @if($recipe->image)
                <img
                    src="{{ asset('storage/' . $recipe->image) }}"
                    alt="{{ $recipe->title }}"
                    class="recipe-details-image"
                >
            @endif

            <div class="recipe-details-content">
                <div class="recipe-heading">
                    <h1>{{ $recipe->title }}</h1>
                    <p>{{ $recipe->description }}</h1>
                </div>

                <div class="recipe-meta">
                    <div class="meta-item">
                        <span>Cooking Time</span>
                        <strong>{{ $recipe->cooking_time }} minutes</strong>
                    </div>

                    <div class="meta-item">
                        <span>Difficulty</span>
                        <strong>{{ ucfirst($recipe->difficulty) }}</strong>
                    </div>

                    <div class="meta-item">
                        <span>Recipe ID</span>
                        <strong>#{{ $recipe->id}}</strong>
                    </div>
                </div>

                <div class="recipe-section">
                    <h2>Cooking Instructions</h2>

                    <p class="recipe-text">
                        {{ $recipe->instructions }}
                    </p>
                </div>

                <div class="recipe-detail-actions">
                    <a href="{{ route('recipe.edit', $recipe) }}" class="edit-btn">
                        Edit Recipe
                    </a>

                    <x-delete-form :action="route('recipe.destroy', $recipe)" />
                </div>

            </div>

        </div>

    </div>

</x-layouts.app>