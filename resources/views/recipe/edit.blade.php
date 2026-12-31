<x-layouts.app title="Edit Recipe">
    <div class="edit-recipe-container">
        <a href="{{ route('recipe.show', $recipe) }}" class="back-link">
            &larr; Back to Recipe
        </a>

        <div class="edit-recipe-card">

            <div class="edit-recipe-header">
                <h1>Edit Recipe</h1>
                <p>Update your recipe details below</p>
            </div>

            <form action="{{ route('recipe.update', $recipe) }}" 
                  method="POST" 
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')
            
                @include('recipe.form')

                <div class="edit-form-actions">
                    <a href="{{ route('recipe.show', $recipe )}}" class="cancel-btn">
                        Cancel
                    </a>

                    <button type="submit" class="update-btn">Update Button</button>

                </div>

            </form>

        </div>

    </div>

</x-layouts.app>