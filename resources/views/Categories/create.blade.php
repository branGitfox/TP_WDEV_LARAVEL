

<form action="{{ route('categories.store') }}" method="POST">
    @csrf
    <label for="name">Nom:</label>
    <input type="text" name="name" id="name" required>
    <button type="submit">Creer une categorie</button>
</form>