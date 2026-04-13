@extends('layouts.app')
@section('content')
    <div class="content">
        <div class="container">
            <div class="d-flex justify-content-between py-3">
                <p class="pt-3">Qua è presente il database dove poter modificare o eliminare la categoria selezionata per
                    il negozio online</p>
            </div>
            <ul class="row">
                <div class="d-flex py-4 justify-content-between">
                    <li class="me-3">{{ $category->name }} </li>
                    <div>
                        <a href="{{ route('categories.edit', $category->id) }}" class="mdf btn btn-dark me-2">Modifica</a>
                        <button type="button" class="elm btn btn-dark me-2" data-bs-toggle="modal"
                            data-bs-target="#exampleModal">
                            Elimina
                        </button>
                    </div>
                </div>
            </ul>
        </div>
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Conferma eliminazione</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Sei sicuro di voler eliminare il prodotto "{{ $category->name }}"?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <input type="submit" value="Elimina Definitivamente" class="btn btn-danger">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
