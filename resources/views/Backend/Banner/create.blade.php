@extends('backend.master')
@section('content')

    @section('site-title')
        Admin | Banner
    @endsection
    @section('page-main-title')
        Add Banner
    @endsection

    <!-- Content wrapper -->
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="button text-end mb-3">
            <a href="{{ route('banner.index') }}" class="btn btn-primary"><i class="bi bi-eye"></i> View</a>
        </div>
            <div class="col-xl-12">
                <!-- File input -->
                <form action="{{ route('banner.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="card">
                        @if (Session::has('success'))
                            <p class="text-success text-center">{{ Session::get('success') }}</p>
                        @endif
                        <div class="card-body">

                            <div class="row">
                               
                                <div class="mb-3 col-6">
                                    <label for="formFile" class="form-label text-danger">Banner Image</label>
                                    <input class="form-control" type="file" name="image" />
                                </div>
                              
                            </div>
                            <div class="mb-3">
                            <a href="{{ route('banner.index') }}" class="btn btn-danger me-2"><i class="bi bi-x-lg"></i> Cancel</a>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save</button>
                        </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>

@endsection
