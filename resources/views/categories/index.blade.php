@extends('layouts.app')

@section('content')
    <div class="content">
        <div class="container">
            <div class="d-flex justify-content-between py-3">
                <p class="pt-3">Qua è presente il database dove poter aggiungere tutte le nuove categorie per il negozio
                    online</p>

                <a href="{{ route('categories.create') }}" class="btn btn-dark d-flex align-items-center">Crea una Nuova
                    Categoria</a>
            </div>
            <ul class="row">
                @foreach ($categories as $category)
                    <div class="d-flex py-4 justify-content-between">
                        <li class="me-3">{{ $category->name }} </li>
                        <a href="{{ route('categories.show', $category->id) }}" class="mdf btn btn-dark me-2">Visualizza</a>
                    </div>
                @endforeach
            </ul>
        </div>
    </div>
@endsection
