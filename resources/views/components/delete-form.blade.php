@props(['action'])

<form method="POST" action="{{ $action }}" class="inline-form"
onsubmit="return confirm('Are you really sure you want to delete this record?')"> 
@csrf
@method('DELETE')
<button type="submit" class="btn">Delete</button>
</form>
