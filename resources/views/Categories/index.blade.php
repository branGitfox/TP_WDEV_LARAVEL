<button><a href="{{ route('categories.create') }}">Creer une categorie</a></button>
@foreach($categories as $category)
<li>{{$category->name}}</li>
<button><a href="{{ route('categories.edit', $category) }}">Modifier</a></button>
<button><a href="{{ route('categories.show', $category) }}">Voir</a></button>
<form action="{{ route('categories.destroy', $category) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit">Supprimer</button>
</form>
@endforeach