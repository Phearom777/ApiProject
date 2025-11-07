@extends('backend.master')
@section('content')

@section('site-title')
    Admin | Logo
@endsection
@section('page-main-title')
    Edit Logo
@endsection

<!-- Content wrapper -->
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="col-xl-12">
            <!-- File input -->
            <form action="{{ route('banner.update') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="card">
                    @if (Session::has('success'))
                        <p class="text-success text-center">{{ Session::get('success') }}</p>
                    @endif
                    @if (Session::has('error'))
                        <p class="text-danger text-center">{{ Session::get('error') }}</p>
                    @endif
                    <div class="card-body">

                        <div class="row">
                            <div class="mb-3 col-6">
                                <input type="text" name="id" value="{{ $banner->id }}">

                                <label for="formFile" class="form-label">Banner Image</label>
                                <input class="form-control" type="file" name="image" 
                                    value="{{ $banner->image }}"  />
                                <input type="hidden" name="img_banner"  value="{{ $banner->image }}" >
                            </div>
                        </div>
                        <div class="my-3 ">
                            <a href="{{ route('banner.index') }}" class="btn btn-danger me-2"><i class="bi bi-x-lg"></i>
                                Cancel</a>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update</button>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection
