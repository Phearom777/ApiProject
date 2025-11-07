@extends('backend.master')
@section('content')

@section('site-title')
    Admin | User
@endsection
@section('page-main-title')
    User List
@endsection

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="button text-end mb-3">
        @if (Session::has('success'))
            <p class="text-success text-center mt-3">{{ Session::get('success') }}</p>
        @endif
        @if (Session::has('error'))
            <p class="text-danger text-center mt-3">{{ Session::get('error') }}</p>
        @endif
        
    </div>
    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>User Name</th>
                        <th>Profile</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                     @php
                        $number = 1;
                    @endphp
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $number++ }}</td>
                            <td>{{ $user->name }}</td>
                            <td>
                                @if ($user->profile)
                                    <img id="show_imglogo" width="47px" height="47px"
                                        class="rounded-circle  logo_img" src="{{ $user->profile }}" alt="Logo Image">
                                @else
                                    No Image
                                @endif
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if ($user->is_admin == 1)
                                    Admin
                                @else
                                    User
                                @endif
                            </td></td>
                            <td>{{ $user->created_at }}</td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('user.edit', $user->id) }}"><i
                                                class="bx bx-edit-alt me-1"></i> Edit</a>
                                       
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
        </div>
    </div>


    <hr class="my-5" />
</div>
<!-- / Content -->
</div>
</div>

@endsection
