@extends('backend.master')
@section('content')

@section('site-title')
    Admin | User
@endsection
@section('page-main-title')
    Edit User
@endsection

<!-- Content wrapper -->
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="col-xl-12">
            <!-- File input -->
            <form action="{{ route('user.update') }}" method="post" enctype="multipart/form-data">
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
                                <input type="hidden" name="id" value="{{ $user->id }}">
                                <label for="formFile" class="form-label">Name</label>
                                <input class="form-control" type="text" name="name"
                                    value="{{ $user->name }}" />
                            </div>
                            <div class="mb-3 col-6">
                                <label for="formFile" class="form-label">Email</label>
                                <input class="form-control" type="email" name="email"
                                    value="{{ $user->email }}" />
                            </div>
                            <div class="mb-3 col-6">
                                <label for="formFile" class="form-label">Role</label>
                                <section name="is_admin"></section>
                                    <select class="form-select" name="is_admin">
                                    <option value="0" {{ $user->is_admin == 0 ? 'selected' : '' }}>User</option>
                                    <option value="1" {{ $user->is_admin == 1 ? 'selected' : '' }}>Admin</option>
                                </select>
                            </div>
                            <div class="mb-3 col-6"> 
                                <label for="formFile" class="form-label">Profile</label>
                                <input class="form-control" type="file" name="profile" value="{{ $user->profile }}"/>
                                <input type="hidden" name="img_profile"  value="{{ $user->profile }}" >
                            </div>
                        </div>
                        <div class="my-3 ">
                            <a href="{{ route('user.index') }}" class="btn btn-danger me-2"><i class="bi bi-x-lg"></i>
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
