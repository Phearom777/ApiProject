@extends('Frontend.layout')
@section('title')
    Product Detail
@endsection
@section('content')
    <main class="product-detail ">

        <section class="review mt-3">
            <div class="container">
                <div class="row">
                    @if ($products)
                        <div class="col-12 col-md-4 col-lg-4">
                            <div class="thumbnail">
                                <img width="100%" class="detail_img" src="{{ $products->thumbnail }}" alt="">
                            </div>
                        </div>
                        <div class="col-12 col-md-8 col-lg-8">
                            <div class="detail">
                                <span class="title mb-3 fw-bold">Price</span>

                                <div class="price-list">

                                    <div class="price d-none">{{ $products->id }}</div>
                                    <div class="regular-price"><strike>$ {{ $products->regular_price }}</strike></div>
                                    <div class="sale-price">$ {{ $products->sale_price }}</div>
                                </div>

                                <div class="group-size">
                                    <span class="title">Title</span>
                                    <div class="description">
                                        {{ $products->name }}
                                    </div>
                                </div>
                                <div class="group-size">
                                    <span class="title">Color Available</span>
                                    <div class="group">
                                        {{ $products->color }}
                                    </div>
                                </div>
                                <div class="group-size">
                                    <span class="title">Size Available</span>
                                    <div class="group">
                                        {{ $products->size }}
                                    </div>
                                </div>
                                <div class="group-size">
                                    <span class="title">Description</span>
                                    <div class="description">

                                        {{ $products->description }}

                                    </div>
                                </div>

                                <div class="group-size ">
                                    <div class="description  mt-2 d-flex justify-center gap-2">
                                        <form action="{{ route('cart.add', $products->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-primary">Add to Cart</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="col-12">
                            <p>Product not found.</p>
                        </div>
                    @endif

                </div>
            </div>
        </section>
        <section>
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h3 class="main-title">
                            RELATED PRODUCTS
                        </h3>
                    </div>
                </div>
                <div class="row">
                    @foreach ($relatedProducts as $item)
                        @if ($item->regular_price != $item->sale_price)
                            <div class="col-6 col-md-4 col-lg-3">
                                <figure>
                                    <div class="thumbnail">
                                        <div class="status">
                                            @if ($item->regular_price != $item->sale_price)
                                                @php
                                                    $discount =
                                                        (($item->regular_price - $item->sale_price) /
                                                            $item->regular_price) *
                                                        100;
                                                @endphp

                                                -{{ round($discount, 0) }}%
                                            @endif
                                        </div>
                                        <a href="{{ route('product.product_detail', $item->id) }}">
                                            <img src="{{ $item->thumbnail }}" class="img" alt="">
                                        </a>
                                    </div>
                                    <div class="detail">
                                        <div class="price-list">
                                            <div class="price d-none">{{ $item->id }}</div>
                                            <div class="regular-price "><strike>US {{ $item->regular_price }}</strike>
                                            </div>
                                            <div class="sale-price ">US {{ $item->sale_price }}</div>
                                        </div>
                                        <h5 class="title"> {{ $item->name }}</h5>
                                    </div>
                                </figure>
                            </div>
                        @else
                            <div class="col-6 col-md-4 col-lg-3">
                                <figure>
                                    <div class="thumbnail">

                                        <a href="{{ route('product.product_detail', $item->id) }}">
                                            <img src="{{ $item->thumbnail }}" class="img" alt="">
                                        </a>
                                    </div>
                                    <div class="detail">
                                        <div class="price-list">
                                            <div class="price d-none">{{ $item->id }}</div>
                                            <div class="regular-price "><strike>US {{ $item->regular_price }}</strike>
                                            </div>
                                            <div class="sale-price ">US {{ $item->sale_price }}</div>
                                        </div>
                                        <h5 class="title"> {{ $item->name }}</h5>
                                    </div>
                                </figure>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>

    </main>
@endsection
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        var qty = 1;
        $('#qty').text(qty);

        $('#plus').click(function() {
            qty++;
            $('#qty').text(qty);
        });

        $('#minus').click(function() {
            if (qty > 1) {
                qty--;
                $('#qty').text(qty);
            }
        });
    });
</script>
