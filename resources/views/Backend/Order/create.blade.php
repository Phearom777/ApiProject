@extends('backend.master')
@section('content')

@section('site-title')
    Admin | Order
@endsection
@section('page-main-title')
    Add Order
@endsection

<!-- Content wrapper -->
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="button text-end mb-3">
            <a href="{{ route('order.index') }}" class="btn btn-primary"><i class="bi bi-eye"></i> View</a>
        </div>
        <div class="col-xl-12">
            <!-- File input -->
            <form action="{{ route('order.create') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="card">
                    @if (Session::has('success'))
                        <p class="text-success text-center mt-3">{{ Session::get('success') }}</p>
                    @endif
                    @if (Session::has('error'))
                        <p class="text-danger text-center mt-3">{{ Session::get('error') }}</p>
                    @endif
                    <div class="card-body">

                        <div class="row">
                            <div class="mb-3 col-6">
                                <label for="status" class="form-label">Status</label>
                                <input class="form-control" type="hidden" name="user_id" value="{{ Auth::id() }}" />

                                <select name="status" class="form-select">
                                    <option value="pending">Pending</option>
                                    <option value="paid">Paid</option>
                                    <option value="shipped">Shipped</option>
                                </select>
                            </div>

                            <div class="col-6 col-md-6 col-lg-6">
                                <label class="form-label">Product Name</label>
                                <select class="form-select" id="product-select" name="items[0][product_id]" required>
                                    <option selected disabled>Select Product Name</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}" data-price="{{ $product->sale_price }}">
                                            {{ $product->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-6 col-md-6 col-lg-6">
                                <label class="form-label">Qty</label>
                                <input type="number" class="form-control" name="items[0][qty]" value="1" min="1" required>
                            </div>

                            <div class="col-6 col-md-6 col-lg-6">
                                <label class="form-label">Price</label>
                                <input type="number" class="form-control" id="product-price" name="items[0][sale_price]"
                                    value="" step="0.01" required>

                            </div>

                            <div class="mb-3 col-12">
                                <label class="form-label text-danger">Address</label>
                                <textarea name="shipping_address" class="form-control" cols="30" rows="10"></textarea>
                            </div>
                        </div>



                        <div class="mb-3">
                            <a href="" class="btn btn-danger me-2"><i class="bi bi-x-lg"></i> Cancel</a>

                            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save</button>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection
