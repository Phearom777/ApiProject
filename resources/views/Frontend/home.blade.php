@extends('Frontend.layout')
@section('title')
    Home
@endsection
@section('content')
    <main class="home ">
        <section class="carousel">
            <div class="container-fluid">
                <div id="carouselExampleIndicators" class="carousel slide carousel-fade" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        @foreach ($banners as $index => $banner)
                            <button type="button" data-bs-target="#carouselExampleIndicators"
                                data-bs-slide-to="{{ $index }}" class="{{ $index == 0 ? 'active' : '' }}"
                                aria-current="{{ $index == 0 ? 'true' : 'false' }}"
                                aria-label="Slide {{ $index + 1 }}"></button>
                        @endforeach
                    </div>

                    <div class="carousel-inner">
                        @foreach ($banners as $index => $banner)
                            <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                <img src="{{ $banner->image }}" class="d-block w-100" alt="...">
                            </div>
                        @endforeach
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>

            </div>
        </section>
        <section>
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h3 class="main-title ">
                            NEW PRODUCTS
                        </h3>
                    </div>
                </div>
                <div class="row">
                    @foreach ($newProducts as $product)
                      @if ($product->regular_price != $product->sale_price)
                        <div class="col-6 col-md-4 col-lg-3">
                            <figure>
                                <div class="thumbnail">
                                    <div class="status">
                                        @if ($product->regular_price != $product->sale_price)
                                            @php
                                                $discount =
                                                    (($product->regular_price - $product->sale_price) /
                                                        $product->regular_price) *
                                                    100;
                                            @endphp

                                            -{{ round($discount, 0) }}%
                                        @endif
                                    </div>
                                    <a href="{{ route('product.product_detail', $product->id )}}">
                                        <img src="{{ $product->thumbnail }}"class="img" alt="">
                                    </a>
                                </div>
                                <div class="detail">
                                    <div class="price-list">
                                        @if ($product->regular_price == $product->sale_price)
                                            <div class="price">${{ $product->sale_price }}</div>
                                        @else
                                            <div class="regular-price"><strike>${{ $product->regular_price }}</strike>
                                            </div>
                                            <div class="sale-price">${{ $product->sale_price }}</div>
                                        @endif
                                    </div>
                                    <h5 class="title">{{ $product->name }}</h5>
                                </div>
                            </figure>
                        </div>
                      @else
                      <div class="col-6 col-md-4 col-lg-3">
                            <figure>
                                <div class="thumbnail">
                                    <a href="{{ route('product.product_detail', $product->id )}}">
                                        <img src="{{ $product->thumbnail }}" class="img" alt="">
                                    </a>
                                </div>
                                <div class="detail">
                                    <div class="price-list">
                                        @if ($product->regular_price == $product->sale_price)
                                            <div class="price">${{ $product->sale_price }}</div>
                                        @else
                                            <div class="regular-price"><strike>${{ $product->regular_price }}</strike>
                                            </div>
                                            <div class="sale-price">${{ $product->sale_price }}</div>
                                        @endif
                                    </div>
                                    <h5 class="title">{{ $product->name }}</h5>
                                </div>
                            </figure>
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
        <section>
            <div class="container">
                <div class="row"> 
                    <div class="col-12">
                        <h3 class="main-title">
                            PROMOTION PRODUCTS
                        </h3>
                    </div>
                </div>
                <div class="row">
                    @foreach ($promotionProduct as $product)
                        <div class="col-6 col-md-4 col-lg-3">
                            <figure>
                                <div class="thumbnail">
                                    <div class="status">
                                        @if ($product->regular_price != $product->sale_price)
                                            @php
                                                $discount =
                                                    (($product->regular_price - $product->sale_price) /
                                                        $product->regular_price) *
                                                    100;
                                            @endphp

                                            -{{ round($discount, 0) }}%
                                        @endif
                                    </div>
                                    <a href="{{ route('product.product_detail',  $product->id )}}">
                                        <img src="{{ $product->thumbnail }}"class="img" alt="">
                                    </a>
                                </div>
                                <div class="detail">
                                    <div class="price-list">
                                        @if ($product->regular_price == $product->sale_price)
                                            <div class="price">${{ $product->sale_price }}</div>
                                        @else
                                            <div class="regular-price"><strike>${{ $product->regular_price }}</strike>
                                            </div>
                                            <div class="sale-price">${{ $product->sale_price }}</div>
                                        @endif
                                    </div>
                                    <h5 class="title">{{ $product->name }}</h5>
                                </div>
                            </figure>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section>
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h3 class="main-title">
                            POPULAR PRODUCTS
                        </h3>
                    </div>
                </div>
                <div class="row">
                    @foreach ($popularproduct as $product)
                      @if ($product->regular_price != $product->sale_price)

                        <div class="col-6 col-md-4 col-lg-3">
                            <figure>
                                <div class="thumbnail">
                                    <div class="status">
                                        @if ($product->regular_price != $product->sale_price)
                                            @php
                                                $discount =
                                                    (($product->regular_price - $product->sale_price) /
                                                        $product->regular_price) *
                                                    100;
                                            @endphp

                                            -{{ round($discount, 0) }}%
                                        @endif
                                    </div>
                                    <a href="{{ route('product.product_detail',  $product->id )}}">
                                        <img src="{{ $product->thumbnail }}" class="img" alt="">
                                    </a>
                                </div>
                                <div class="detail">
                                    <div class="price-list">
                                        @if ($product->regular_price == $product->sale_price)
                                            <div class="price">${{ $product->sale_price }}</div>
                                        @else
                                            <div class="regular-price"><strike>${{ $product->regular_price }}</strike>
                                            </div>
                                            <div class="sale-price">${{ $product->sale_price }}</div>
                                        @endif
                                    </div>
                                    <h5 class="title">{{ $product->name }}</h5>
                                </div>
                            </figure>
                        </div>
                        @else
                             <div class="col-6 col-md-4 col-lg-3">
                            <figure>
                                <div class="thumbnail">
                                    <a href="{{ route('product.product_detail',  $product->id )}}">
                                        <img src="{{ $product->thumbnail }}" class="img" alt="">
                                    </a>
                                </div>
                                <div class="detail">
                                    <div class="price-list">
                                        @if ($product->regular_price == $product->sale_price)
                                            <div class="price">${{ $product->sale_price }}</div>
                                        @else
                                            <div class="regular-price"><strike>${{ $product->regular_price }}</strike>
                                            </div>
                                            <div class="sale-price">${{ $product->sale_price }}</div>
                                        @endif
                                    </div>
                                    <h5 class="title">{{ $product->name }}</h5>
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
