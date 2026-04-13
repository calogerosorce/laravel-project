@extends('layouts.app')

@section('content')
    <div class="content">
        <div class="container">

            <form action="{{ route('categories.update', $category) }}" method="POST" class="pt-3">
                @csrf
                @method('PUT')
                <div>
                    <label for="title" class="form-label mt-2">Titolo</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ $category->name }}"
                        required>
                </div>
                <button type="submit" value="Salva" class="btn btn-dark mt-2">Salva</button>
            </form>
        </div>
    </div>
@endsection
