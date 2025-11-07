@extends('backend.master')
@section('content')
    <div class="content-wrapper">
    @section('site-title')
        Admin | News
    @endsection
    @section('page-main-title')
        List News
    @endsection

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="button text-end mb-3">
            <a href="{{ route('news.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg fw-bold"></i> Add
                News</a>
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
                            <th>Title</th>
                            <th>Image</th>
                            <th>Create At</th>
                            <th>Update At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @php
                            $number = 1;
                        @endphp
                        @foreach ($news as $new )
                            <tr>
                                <td>{{$number++}}</td>
                                <td>{{$new->title}}</td>
                                 <td>
                                    @if ($new->image)
                                        <img id="show_imglogo" width="47px" height="47px"
                                            class="rounded-circle  logo_img" src="{{ $new->image }}"
                                            alt="">
                                    @else
                                        No Image
                                    @endif
                                </td>
                                <td>{{$new->created_at}}</td>
                                <td>{{$new->updated_at}}</td>

                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="{{route('news.edit', $new->id)}}"><i class="bx bx-edit-alt me-1"></i>
                                                Edit</a>
                                            <button class="dropdown-item"data-id="{{ $new->id }}"
                                                id="delete_news"><i class="bx bx-trash me-1"></i>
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
            <form action="{{route('news.destroy')}}" method="post">
                @csrf
                <div class="modal fade" id="modal_delete_news" tabindex="-1" style="display: none;" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel1">Are you sure to remove this post?</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <input type="hidden" id="news_id" name="news_id">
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
