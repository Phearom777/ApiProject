@extends('backend.master')
@section('content')
    <div class="content-wrapper">
    @section('site-title')
        Admin | Product
    @endsection
    @section('page-main-title')
        List Product
    @endsection

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="button text-end mb-3">
            <a href="{{ route('product.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg fw-bold"></i> Add
                Product</a>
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
                            <th>Product</th>
                            <th>Category</th>
                            <th>r_price</th>
                            <th>s_price</th>
                            <th>color</th>
                            <th>price</th>
                            <th>Image</th>
                            <th>insert By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @php
                            $number = 1;
                        @endphp
                        @foreach ($products as $product)
                            <tr>
                                <td>{{ $number++ }}</td>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->category->category_name }}</td>
                                <td>${{ $product->regular_price }}</td>
                                <td>${{ $product->sale_price }}</td>
                                <td>{{ $product->color }}</td>
                                <td>{{ $product->size }}</td>
                                <td>
                                    @if ($product->thumbnail)
                                        <img id="show_imglogo" width="47px" height="47px"
                                            class="rounded-circle  logo_img" src="{{ $product->thumbnail }}"
                                            alt="Logo Image">
                                    @else
                                        No Image
                                    @endif
                                </td>
                                
                                <td>{{ $product->user->name }}</td>

                                
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="{{route('product.edit', $product->id)}}"><i class="bx bx-edit-alt me-1"></i>
                                                Edit</a>
                                            <button class="dropdown-item"data-id="{{ $product->id }}"
                                                id="delete_product"><i class="bx bx-trash me-1"></i>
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
            <form action="{{route('product.destroy')}}" method="post">
                @csrf
                <div class="modal fade" id="modal_delete_product" tabindex="-1" style="display: none;" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel1">Are you sure to remove this post?</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <input type="hidden" id="product_id" name="product_id">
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
