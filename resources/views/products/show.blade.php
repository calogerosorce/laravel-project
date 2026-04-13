@extends('layouts.app')
@section('content')
    <div class="content">
        <div class="container">
            <div class="image d-flex justify-content-center pt-4">
                @if ($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}" class="img-fluid">
                @endif
            </div>
            <div class="d-flex py-4 justify-content-end">
                <a href="{{ route('products.edit', $product) }}" class="mdf btn btn-dark me-2">Modifica</a>
                <button type="button" class="elm btn btn-dark me-2" data-bs-toggle="modal" data-bs-target="#exampleModal">
                    Elimina
                </button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Torna alla lista</a>
            </div>

            <div class="card text-center py-3">
                <h2>{{ $product->title }}</h2>
                <small><strong>Categoria:</strong> {{ $product->category->name }}
                    @if (count($product->languages) > 0)
                        | <strong>Lingua:</strong>
                        @foreach ($product->languages as $language)
                            {{ $language->name }}{{ !$loop->last ? ',' : '' }}
                        @endforeach
                    @endif
                </small>
                <div class="d-flex flex-wrap my-3 justify-content-center">
                    <div class="me-3">
                        <strong>Prezzo:</strong> €{{ number_format($product->price, 2) }}
                    </div>
                    <div class="me-3">
                        <strong>Valutazione:</strong> {{ $product->rating ?? 'N/A' }} / 5
                    </div>
                    <div>
                        <strong>Stock:</strong> {{ $product->stock }}
                    </div>
                </div>
                <h3>{{ $product->description }}</h3>

                <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Conferma eliminazione</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                Sei sicuro di voler eliminare il prodotto "{{ $product->title }}"?
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
                                <form action="{{ route('products.destroy', $product) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <input type="submit" value="Elimina Definitivamente" class="btn btn-danger">
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
