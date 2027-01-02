<x-layouts.app title="Recipes">

    <div class="recipes-container">

        <div class="recipes-header">
            <h1>Recipes</h1>

            <a href="{{ route('recipe.create') }}" class="btn">Create Recipe</a>
        </div>

        <div class="search-controls">
            <label for="recipe-search">Search recipes</label>
            <input class="search-input" type="search" id="recipe-search" name="search" placeholder="Search recipes...">
            <button type="button" id="search-button" class="btn">Search</button>
        </div>

        <div id="recipe-body" class="recipe-grid">

            @forelse($recipes as $recipe)

                <div class="recipe-card">

                    <a href="{{ route('recipe.show', $recipe) }}" class="recipe-card-link">

                        @if($recipe->image)
                            <img
                                src="{{ asset('storage/' . $recipe->image) }}"
                                alt="{{ $recipe->title }}"
                                class="recipe-image"
                            >
                        @else
                            <div class="no-image">
                                No Image Available
                            </div>
                        @endif

                        <div class="recipe-content">

                            <h2>{{ $recipe->title }}</h2>

                            <p>{{ $recipe->description }}</p>

                            <div class="recipe-info">
                                <span>
                                    {{ $recipe->cooking_time }} minutes
                                </span>

                                <span class="difficulty">
                                    {{ ucfirst($recipe->difficulty) }}
                                </span>
                            </div>

                        </div>
                    </a>

                    <div class="recipe-actions">
                        <a href="{{ route('recipe.edit', $recipe) }}"
                            class="edit-btn">
                            Edit
                        </a>

                        <x-delete-form :action="route('recipe.destroy', $recipe)" />
                    </div>

                </div>

            @empty

                <p>No recipe have been added yet.</p>

            @endforelse
        
        </div>

    </div>

    <div id="recipe-pagination" class="pagination-controls"></div>

</x-layouts.app>