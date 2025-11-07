@extends('backend.master')
@section('content')
    <div class="content-wrapper">
    @section('site-title')
        Admin | List Category
    @endsection
    @section('page-main-title')
        List Category
    @endsection

    <div class="container-xxl flex-grow-1 container-p-y">
        @if (Session::has('success'))
            <p class="text-success text-center mt-3">{{ Session::get('success') }}</p>
        @endif
        @if (Session::has('error'))
            <p class="text-danger text-center mt-3">{{ Session::get('error') }}</p>
        @endif
        <div class="button text-end mb-3">

            <a href="{{ route('category.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg fw-bold"></i> Add
                Category</a>
        </div>
        <div class="card">
            <div class="table-responsive text-nowrap">
                <table class="table text-center">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Category Name</th>
                            <th>Created At</th>
                            <th>Updated At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                         @php
                        $number = 1;
                    @endphp
                        @foreach ($categories as $category)
                            <tr>
                                <td>{{ $number++ }}</td>
                                <td>{{ $category->category_name }}</td>
                                <td>{{ $category->created_at }}</td>
                                <td>{{ $category->updated_at }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="/admin/editCategory/{{ $category->id }}"><i
                                                    class="bx bx-edit-alt me-1"></i> Edit</a>
                                            <button class="dropdown-item" id="delete_category"
                                                data-id="{{ $category->id }}"><i class="bx bx-trash me-1"></i>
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
            <form action="{{ route('category.destroy') }}" method="post">
                @csrf
                <div class="modal fade" id="modal_delete_category" tabindex="-1" style="display: none;"
                    aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel1">Are you sure to remove this post?</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-footer">
                                <input type="hidden" id="category_id" value="" name="category_id">
                                <button type="button"
                                    class="btn btn-outline-secondary"data-bs-dismiss="modal">Cancel</button>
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
