@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
@foreach($products as $product)
    <div class="col-md-3 mb-4">
        <div class="card h-100">
            <img src="{{ $product['image'] }}" class="card-img-top">
            <div class="card-body">
                <h5 class="card-title">{{ $product['name'] }}</h5>
                <p>{{ $product['description'] }}</p>
                <p class="fw-bold">Price: {{ $product['price'] }} EGP</p>

                <form action="/add-to-cart" method="POST">
                    @csrf
                    <input type="hidden" name="product_name" value="{{ $product['name'] }}">
                    <button type="submit" class="btn btn-primary">Add to Cart</button>
                </form>

            </div>
        </div>
    </div>
@endforeach
</div>
