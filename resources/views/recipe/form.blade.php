@php
    $recipe = $recipe ?? new \App\Models\Recipe;
@endphp
<x-form-input name="title" label="Title" :value="$recipe->title" />
<x-form-textarea name="description" label="Description" :value="$recipe->description" />
<x-form-input name="ingredients" label="Ingredients" :value="$recipe->ingredients" />
<x-form-textarea name="instructions" label="Instructions" :value="$recipe->instruction" />
<x-form-input name="cooking_time" label="Cooking_Time" :value="$recipe->cooking_time" />

<div class="form-group">
    <label for="difficulty">Difficulty</label>
    <select id="difficulty" name="difficulty">
        @foreach(['easy', 'medium', 'hard'] as $level)
            <option value="{{ $level }}" @selected(old('difficulty', $recipe->difficulty) === $level)> {{ $level }} </option>
        @endforeach
    </select>
    @error('difficulty')
        <p class="error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="image">Recipe Image</label>

    <input type="file" name="image" id="image" accept="image/*"> 
    @error('image')
        <p class="error">{{ $message }}</p>
    @enderror
</div>


        

