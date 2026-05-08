<x-app-layout>
<div class="container mt-5">
    <h3>Edit Kategori</h3>

    <form action="{{ route('kategori.update', $category->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Kategori</label>
            <input type="text"
                   name="category_name"
                   class="form-control"
                   value="{{ old('category_name', $category->category_name) }}">
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('kategori.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
</x-app-layout>

