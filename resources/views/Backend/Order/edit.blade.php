@extends('backend.master')
@section('content')

@section('site-title')
    Admin | Order
@endsection
@section('page-main-title')
    Edit Order
@endsection

<!-- Content wrapper -->
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="button text-end mb-3">
            <a href="{{ route('order.index') }}" class="btn btn-primary"><i class="bi bi-eye"></i> View</a>
        </div>
        <div class="col-xl-12">
            <!-- File input -->
            <form action="{{ route('order.update') }}" method="post" enctype="multipart/form-data">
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
                                <input type="hidden" name="id" id="" value="{{ $order->id }}">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" id="" class="form-select">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending
                                    </option>
                                    <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Paid
                                    </option>
                                </select>
                            </div>

                            <div class="mb-3 col-12">
                                <label for="address" class="form-label text-danger">Address</label>
                                <textarea name="shipping_address" class="form-control" cols="30" rows="10">{{ $order->shipping_address }}</textarea>
                            </div>
                        </div>
                        <div class="mb-3">
                            <a href="{{ route('order.index') }}" class="btn btn-danger me-2"><i class="bi bi-x-lg"></i>
                                Cancel</a>

                            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save</button>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection
