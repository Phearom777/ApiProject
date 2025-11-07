@extends('backend.master')
@section('content')

@section('site-title')
    Admin | Product
@endsection
@section('page-main-title')
    Edit Product
@endsection

<!-- Content wrapper -->
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="button text-end mb-3">
            <a href="{{ route('product.index') }}" class="btn btn-primary"><i class="bi bi-eye"></i> View</a>
        </div>
        <div class="col-xl-12">
            <!-- File input -->
            <form action="{{ route('news.update') }}" method="post" enctype="multipart/form-data">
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
                                <label for="formFile" class="form-label">Title</label>
                                <input class="form-control" type="text" name="title" value="{{$new->title}}" />
                                <input class="form-control" type="hidden" name="id" value="{{$new->id}}" />

                            </div>
                        
                            <div class="mb-3 col-6">
                                <label for="formFile" class="form-label ">Image</label>
                                <input class="form-control" type="file" name="image"  />
                                <input class="form-control" type="hidden" name="no_edit_image" value="{{$new->image}}" />
                            </div>
                            <div class="mb-3 col-12">
                                <label for="formFile" class="form-label ">Description</label>
                                <textarea name="description" class="form-control"  cols="30" rows="10">{{$new->description}}</textarea>
                            </div>

                        </div>
                        <div class="mb-3">
                            <a href="{{ route('product.index') }}" class="btn btn-danger me-2"><i
                                    class="bi bi-x-lg"></i> Cancel</a>

                            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save</button>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection
