@extends('Frontend.layout')
@section('title')
    Shop
@endsection
@section('content')
    <main class="shop">
        <section>
            <div class="container">
                <!-- Category Toggle Button (visible only on small devices) -->
                <div class="category-toggle  d-lg-none text-start mt-3 mb-2">
                    <button id="toggleCategory" class="btn btn-outline-dark">
                        ☰ Category
                    </button>
                </div>

                <div class="row mt-5">
                    <!-- Products -->

                    @if ($products->count() > 0)
                        <div class="col-lg-9">

                            <div class="row">
                                @foreach ($products as $product)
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
                                                    <a href="{{ route('product.product_detail', $product->id) }}">
                                                        <img src="{{ $product->thumbnail }}"class="shop_img" alt="">
                                                    </a>
                                                </div>
                                                <div class="detail">
                                                    <div class="price-list">
                                                        @if ($product->regular_price == $product->sale_price)
                                                            <div class="price">${{ $product->sale_price }}</div>
                                                        @else
                                                            <div class="regular-price">
                                                                <strike>${{ $product->regular_price }}</strike>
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
                                                    <a href="{{ route('product.product_detail', $product->id) }}">
                                                        <img src="{{ $product->thumbnail }}"class="shop_img" alt="">
                                                    </a>
                                                </div>
                                                <div class="detail">
                                                    <div class="price-list">
                                                        @if ($product->regular_price == $product->sale_price)
                                                            <div class="price">${{ $product->sale_price }}</div>
                                                        @else
                                                            <div class="regular-price">
                                                                <strike>${{ $product->regular_price }}</strike>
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

                                    <div class="col-12">
                                        @if ($products->lastPage() > 1)
                                            <ul class="pagination">
                                                @for ($i = 1; $i <= $products->lastPage(); $i++)
                                                    <li class="{{ $products->currentPage() == $i ? 'active' : '' }}">
                                                        <a href="{{ $products->url($i) }}">{{ $i }}</a>
                                                    </li>
                                                @endfor
                                            </ul>
                                        @endif
                                    </div>

                            </div>
                        </div>
                    @else
                        <div class="col-12 text-center py-5">
                            <h4>No product found</h4>
                        </div>
                    @endif

                    <!-- Sidebar for medium and up -->
                    <div class="col-md-3 d-none d-md-block">
                        <div class="filter">
                            <h4 class="title">Category</h4>
                            <form action="{{ route('Frontend.shop') }}" method="get">
                                <ul>
                                    <li><button type="submit" name="filter" value="all">All</button></li>
                                    @foreach ($categories as $item)
                                        <li>
                                            <button type="submit" name="cat" value="{{ $item->category_name }}">
                                                {{ $item->category_name }}
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>

                                <h4 class="title mt-4">Price</h4>
                                <div class="block-price mt-4">
                                    <button type="submit" class="btn btn-outline-warning" name="price"
                                        value="min">Low</button>
                                    <button type="submit" class="btn btn-outline-primary" name="price"
                                        value="max">High</button>
                                </div>

                                <h4 class="title mt-4">Promotion</h4>
                                <div class="block-price mt-4">
                                    <button type="submit" class="btn btn-outline-danger" name="promotion"
                                        value="true">Promotion</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Off-canvas sidebar for small devices -->
        <div id="mobileCategorySidebar" class="mobile-category-sidebar  d-lg-none">
            <button id="closeCategory" class="btn-close" title="Close">&times;</button>
            <div class="filter">
                <h4 class="title">Category</h4>
                <ul>
                    <li><a href="/shop">ALL</a></li>
                    <li><a href="/shop?cat=men">Men</a></li>
                    <li><a href="/shop?cat=women">Women</a></li>
                    <li><a href="/shop?cat=girl">Girl</a></li>
                    <li><a href="/shop?cat=boy">Boy</a></li>
                </ul>

                <h4 class="title mt-4">Price</h4>
                <div class="block-price mt-4">
                    <a href="/shop?price=max">High</a>
                    <a href="/shop?price=min">Low</a>
                </div>

                <h4 class="title mt-4">Promotion</h4>
                <div class="block-price mt-4">
                    <a href="/shop?promotion=true">Promotion Product</a>
                </div>
            </div>
        </div>

        <!-- Overlay for sidebar -->
        <div id="overlay" class="overlay d-lg-none"></div>
    </main>
@endsection
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(function() {
        $('#toggleCategory').click(function() {
            $('#mobileCategorySidebar').addClass('active');
            $('#overlay').addClass('active');
        });

        $('#closeCategory, #overlay').click(function() {
            $('#mobileCategorySidebar').removeClass('active');
            $('#overlay').removeClass('active');
        });
    });
</script>
