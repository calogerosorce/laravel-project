@extends('layouts.app')

@section('content')
    <div class="content">
        <div class="container">

            <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" class="pt-3">
                @csrf
                @method('PUT')
                <div>
                    <label for="title" class="form-label mt-2">Titolo</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ $product->title }}"
                        required>
                </div>
                <div>
                    <label for="price" class="form-label mt-2">Prezzo</label>
                    <input type="number" class="form-control" id="price" name="price" value="{{ $product->price }}"
                        required>
                </div>
                <div>
                    <label for="image" class="form-label mt-2">Immagine di copertina</label>
                    <input type="file" class="form-control" id="image" name="image">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}"
                            class="img-fluid w-25">
                    @endif
                </div>
                <div>
                    <label for="category_id" class="form-label mt-2">Categoria</label>
                    <select class="form-control" id="category_id" name="category_id" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="d-flex flex-wrap mt-3">
                    @foreach ($languages as $language)
                        <div class="me-3">
                            <input type="checkbox" name="languages[]" value="{{ $language->id }}"
                                id="language_{{ $language->id }}"
                                {{ $languages->contains($language->id) ? 'checked' : '' }}>
                            <label for="language_{{ $language->id }}">{{ $language->name }}</label>
                        </div>
                    @endforeach
                </div>
                <div>
                    <label for="stock" class="form-label mt-2">Stock</label>
                    <input type="number" class="form-control" id="stock" name="stock" value="{{ $product->stock }}"
                        required>
                </div>
                <div>
                    <label for="rating" class="form-label mt-2">Valutazione</label>
                    <input type="number" class="form-control" id="rating" name="rating" value="{{ $product->rating }}"
                        required>
                </div>
                <div>
                    <label for="description" class="form-label mt-2">Descrizione</label>
                    <textarea class="form-control" id="description" name="description" required>{{ $product->description }}</textarea>
                </div>
                <button type="submit" value="Salva" class="btn btn-dark mt-2">Salva</button>
            </form>
        </div>
    </div>
@endsection
