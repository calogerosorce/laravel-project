@extends('layouts.app')

@section('content')
    <div class="content">
        <div class="container">
            <div class="d-flex justify-content-between py-3">
                <p class="pt-3">Qua è presente il database dove poter aggiungere tutti i prodotti per il negozio online</p>

                <a href="{{ route('products.create') }}" class="btn btn-dark d-flex align-items-center">Crea Nuovo
                    Prodotto</a>
            </div>
            <div class="row">
                @foreach ($products as $product)
                    <x-card>
                        @slot('product', $product)
                    </x-card>
                @endforeach
            </div>
        </div>
    </div>
@endsection
