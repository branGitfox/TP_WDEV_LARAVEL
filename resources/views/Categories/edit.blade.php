<form action="{{ route('categories.update', $category) }}" method="POST">
    @csrf
    @method('PUT')
    <label for="name">Nom:</label>
    <input type="text" name="name" id="name" value="{{ $category->name }}" required>
    <button type="submit">Update Category</button>
</form>