@extends('layouts.app')

@section('content')
    <div class="content">
        <div class="container">
            <div class="d-flex justify-content-between py-3">
                <p class="pt-3">Qua è presente il database dove poter aggiungere tutte le nuove lingue per il negozio
                    online</p>

                <a href="{{ route('languages.create') }}" class="btn btn-dark d-flex align-items-center">Crea una Nuova
                    Lingua</a>
            </div>
            <ul class="row">
                @foreach ($languages as $language)
                    <div class="d-flex py-4 justify-content-between">
                        <li class="me-3">{{ $language->name }} </li>
                        <a href="{{ route('languages.show', $language->id) }}" class="mdf btn btn-dark me-2">Visualizza</a>
                    </div>
                @endforeach
            </ul>
        </div>
    </div>
@endsection
