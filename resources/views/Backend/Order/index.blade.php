@extends('backend.master')
@section('content')
    <div class="content-wrapper">
    @section('site-title')
        Admin | Order
    @endsection
    @section('page-main-title')
        List Order
    @endsection

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="button text-end mb-3">
            <a href="{{ route('order.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg fw-bold"></i> Add
                Order</a>
        </div>
        @if (Session::has('success'))
            <p class="text-success text-center mt-3">{{ Session::get('success') }}</p>
        @endif
        @if (Session::has('error'))
            <p class="text-danger text-center mt-3">{{ Session::get('error') }}</p>
        @endif
        <div class="card">
            <div class="table-responsive text-nowrap text-center">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Customer</th>
                            <th>Profile</th>
                            <th>Total Price</th>
                            <th>Status</th>
                            <th>Address</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @php
                            $number = 1;
                        @endphp
                        @foreach ($orders as $order)
                            <tr>
                                <td>{{ $number++ }}</td>
                                <td>{{ $order->user->name }}</td>

                                <td>
                                    @if ($order->user->profile)
                                        <img id="show_imglogo" width="47px" height="47px"
                                            class="rounded-circle  logo_img" src="{{ $order->user->profile }}"
                                            alt="Logo Image">
                                    @else
                                        No Image
                                    @endif
                                </td>
                                <td>${{ $order->total }}</td>
                                <td>
                                    @if ($order->status === 'paid')
                                        <span class="badge bg-primary">Paid</span>
                                    @elseif($order->status === 'pending')
                                        <span class="badge bg-danger">Pending</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($order->status) }}</span>
                                    @endif
                                </td>
                                <td>{{ $order->shipping_address }}</td>
                                <td>{{ $order->order_date }}</td>

                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ route('order.edit', $order->id) }}"><i
                                                    class="bx bx-edit-alt me-1"></i>
                                                Edit</a>
                                            <button class="dropdown-item"data-id="{{ $order->id }}"
                                                id="delete_order"><i class="bx bx-trash me-1"></i>
                                                Delete</button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            <form action="{{route('order.destroy')}}" method="post">
                @csrf
                <div class="modal fade" id="modal_delete_order" tabindex="-1" style="display: none;"
                    aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel1">Are you sure to remove this order?</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <input type="hidden" id="order_id" name="order_id">
                            <div class="modal-footer">

                                <button type="button" class="btn btn-outline-secondary"
                                    data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </div>
                        </div>
                    </div>
            </form>
        </div>

        <hr class="my-5" />
    </div>
    <!-- / Content -->
</div>
</div>

@endsection
