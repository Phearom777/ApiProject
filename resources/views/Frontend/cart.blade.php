@extends('Frontend.layout')

@section('title')
    Shopping Cart
@endsection

@section('content')
    <div class="container py-5 ">

        <!-- Cart Items -->
        <div class="row gy-4">
        <h2 class="mb-4 text-center text-md-start">🛒 Shopping Cart</h2>

            @forelse($cart as $id => $item)
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="row g-0 align-items-center flex-nowrap gap-0 scrollbar-w-0 overflow-auto">

                            <!-- Product Image -->
                            <div class="col-3 col-md-2 text-center">
                                <img src="{{ $item['thumbnail'] }}" class="img-fluid rounded w-50" alt="{{ $item['name'] }}">
                            </div>

                            <!-- Product Info -->
                            <div class="col-6 col-md-4">
                                <div class="card-body">
                                    <h5 class="card-title fs-6 mb-1">{{ $item['name'] }}</h5>

                                    <!-- Select Size -->
                                    <div class="mb-1">
                                        <label class="small text-muted">Size:</label>
                                        <select class="form-select form-select-sm w-auto d-inline-block" name="size">
                                            @foreach (explode(',', $item['size']) as $size)
                                                <option value="{{ trim($size) }}"
                                                    {{ isset($item['selected_size']) && trim($size) == $item['selected_size'] ? 'selected' : '' }}>
                                                    {{ trim($size) }}
                                                </option>
                                            @endforeach
                                        </select>

                                    </div>

                                    <!-- Select Color -->
                                    <div>
                                        <label class="small text-muted">Color:</label>
                                        <select class="form-select form-select-sm w-auto d-inline-block" name="color">
                                            @foreach (explode(',', $item['color']) as $color)
                                                <option value="{{ trim($color) }}"
                                                    {{ isset($item['selected_color']) && trim($color) == $item['selected_color'] ? 'selected' : '' }}>
                                                    {{ trim($color) }}
                                                </option>
                                            @endforeach
                                        </select>

                                    </div>
                                </div>
                            </div>

                            <!-- Quantity -->
                            <div class="col-2 col-md-2 text-center">
                                <input type="number" class="form-control form-control-sm w-75 mx-auto"
                                    value="{{ $item['quantity'] }}" min="1">
                            </div>

                            <!-- Price -->
                            <div class="col-3 col-md-1 text-center">
                                <p class="mb-0">${{ number_format($item['price'], 2) }}</p>
                            </div>

                            <!-- Subtotal -->
                            <div class="col-2 col-md-2 text-center">
                                <p class="mb-0">${{ number_format($item['price'] * $item['quantity'], 2) }}</p>
                            </div>

                            <!-- Remove -->
                            <div class="col-2 col-md-1 text-center">
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">✖</button>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center">Your cart is empty.</p>
                </div>
            @endforelse
        </div>

        <!-- Cart Summary -->
        @php
            $total = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }
        @endphp

        @if (count($cart) > 0)
            <div class="cart bg-gray  p-3 mt-3 rounded-2 shadow-sm">
                <div class="summary ">
                    <strong class="card-title">Cart Summary</strong>
                    <div class="d-flex gap-3 mt-3">
                        <span>Total</span>
                        <strong>${{ number_format($total, 2) }}</strong>
                    </div>
                    <hr>
                    <a href="#" class="btn btn-success w-100">Proceed to Checkout</a>
                </div>
            </div>
        @endif
    </div>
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
