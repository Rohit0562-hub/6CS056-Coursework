@php
    $recipe = $recipe ?? new \App\Models\Recipe;
@endphp

<div class="recipe-form">

    <x-form-input 
        name="title" 
        label="Recipe Title" 
        :value="old('title', $recipe->title ?? '')" 
    />

    <x-form-textarea 
        name="description" 
        label="Description" 
        :value="old('description', $recipe->description ?? '')" 
    />

    <x-form-input 
        name="ingredients" 
        label="Ingredients" 
        :value="old('ingredients', $recipe->ingredients ?? '')" 
    />

    <x-form-textarea 
        name="instructions" 
        label="Cooking Instructions" 
        :value="old('instructions' , $recipe->instructions ?? '')" 
    />
    <x-form-input 
        name="cooking_time" 
        label="Cooking Time (minutes)" 
        :value="old('cooking_time', $recipe->cooking_time ?? '')" 
    />

    <div class="form-group">
        <label for="difficulty">Difficulty</label>

        <select id="difficulty" name="difficulty">
            @foreach(['easy', 'medium', 'hard'] as $level)
            <option value="{{ $level }}" 
                @selected(old('difficulty', $recipe->difficulty) === $level)> 
                {{ ucfirst($level) }} 
            </option>
            @endforeach
        </select>

        @error('difficulty')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="image">Recipe Image</label>

        @if($recipe->image)
            <div class="current-image">
                <p>Current Image:</p>

                <img
                    src="{{ asset('storage/' . $recipe->image) }}"
                    alt="{{ $recipe->title }}"
                    class="edit-image-preview"
                >
            </div>
        @endif

        <input type="file" name="image" id="image" accept="image/*"> 

        <p class="form-hint">
            Leave empty if you don't want to change the current image.
        </p>
        
        @error('image')
            <p class="error">{{ $message }}</p>
        @enderror
    </div>
    
<div>


        

