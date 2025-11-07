@extends('backend.master')
@section('content')

@section('site-title')
    Admin | Logo
@endsection
@section('page-main-title')
    Logo
@endsection

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="button text-end mb-3">
        @if (Session::has('success'))
            <p class="text-success text-center mt-3">{{ Session::get('success') }}</p>
        @endif
        @if (Session::has('error'))
            <p class="text-danger text-center mt-3">{{ Session::get('error') }}</p>
        @endif
        <a href="{{ route('logo.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg fw-bold"></i> Add Logo</a>
    </div>
    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Size Name</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                     @php
                        $number = 1;
                    @endphp
                    @foreach ($logos as $logo)
                        <tr>
                            <td>{{ $number++ }}</td>
                            <td>
                                @if ($logo->logo)
                                    <img id="show_imglogo" width="47px" height="47px"
                                        class="rounded-circle  logo_img" src="{{ $logo->logo }}" alt="Logo Image">
                                @else
                                    No Image
                                @endif
                            </td>
                            <td>{{ $logo->created_at }}</td>
                            <td>{{ $logo->updated_at }}</td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('logo.edit', $logo->id) }}"><i
                                                class="bx bx-edit-alt me-1"></i> Edit</a>
                                        <button class="dropdown-item"data-id="{{ $logo->id }}" id="delete_logo"><i
                                                class="bx bx-trash me-1"></i>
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
        <form action="{{route('logo.destroy')}}" method="post">
            @csrf
            <div class="modal fade" id="modal_delete_logo" tabindex="-1" style="display: none;" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel1">Are you sure to remove this post?</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                         <div class="modal-footer">
                                <input type="hidden" id="logo_id" value="" name="logo_id">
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
