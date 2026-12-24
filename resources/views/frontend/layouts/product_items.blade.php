@foreach ($products as $product)
    @include('frontend.layouts.product_card', ['product' => $product])
@endforeach
