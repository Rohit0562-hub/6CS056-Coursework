<x-layouts.app title="Edit Recipe">
    <h1>Edit Recipe</h1>

    <form action="{{ route('recipe.update', $recipe) }}" method="POST" enctype="multipart/form-data">

    @csrf
    @method('PUT')

    @include('recipe.form')

    <button type="submit" class="btn">Update Recipe</button>
    <a href="{{ route('recipe.show', $recipe) }}">Cancel</a>
    </form>

</x-layouts.app>