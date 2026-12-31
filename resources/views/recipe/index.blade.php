<x-layouts.app title="Recipes">
    <h1>Recipes</h1>

    <a href="{{ route('recipe.create') }}" class="btn">Create Recipe</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Ingredients</th>
                <th>Cooking-Time</th>
                <th>Difficulty</th>
                <th>Image</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($recipes as $recipe)
                <tr>
                    <td>{{ $recipe->id }}</td>
                    <td>{{ $recipe->title }}</td>
                    <td>{{ $recipe->description }}</td>
                    <td>{{ $recipe->ingredients }}</td>
                    <td>{{ $recipe->cooking_time }}</td>
                    <td>{{ $recipe->difficulty }}</td>
                    <td>
                        @if($recipe->image)
                            <img src="{{ asset('storage/' . $recipe->image) }}"
                                 alt="{{ $recipe->title }}"
                                 class="recipe-image">
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('recipe.show', $recipe) }}">View</a>

                        <a href="{{ route('recipe.edit', $recipe) }}">Edit</a>

                        <x-delete-form :action="route('recipe.destroy', $recipe)" />
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="7">
                        No recipes found
                    </td>
                </tr>
                @endforelse
        </tbody>
    </table>

</x-layouts.app>