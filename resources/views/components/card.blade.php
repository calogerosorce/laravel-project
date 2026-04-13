<a class="col-4 pb-3" href="{{ route('products.show', $product) }}">
    <div class="card s">
        <!-- Be present above all else. - Naval Ravikant -->

        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}">

        <h3 class="card-title text-center">{{ $product->title }}</h3>
        <p class="text-center">Prezzo: {{ $product->price }} €</p>

    </div>
</a>
