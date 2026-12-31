<x-layouts.app title="Create Recipe">
    <h1>Create Recipe </h1>
    <form method="POST" action="{{ route('recipe.store') }}" enctype="multipart/form-data">
        @csrf

        @include('recipe.form')

        <button type="submit" class="btn">Create Recipe</button>
        <a href="{{ route('recipe.index') }}">Cancel</a>
    </form>

</x-layouts.app>
