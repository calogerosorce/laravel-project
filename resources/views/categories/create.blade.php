@extends('layouts.app')

@section('content')
    <div class="content">
        <div class="container">

            <form action="{{ route('categories.store') }}" method="POST" class="pt-3">
                @csrf
                <div>
                    <label for="name" class="form-label mt-2">Titolo</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <button type="submit" value="Salva" class="btn btn-dark mt-2">Crea</button>
            </form>
        </div>
    </div>
@endsection
