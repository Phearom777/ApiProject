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
            <form action="{{ route('product.update') }}" method="post" enctype="multipart/form-data">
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
                                <label for="formFile" class="form-label">Name</label>
                                <input class="form-control" type="text" name="name"
                                    value="{{ $product->name }}" />
                                <input type="hidden" name="id" id="" value="{{ $product->id }}">
                            </div>
                            <div class="mb-3 col-6">
                                <label for="formFile" class="form-label">Stock</label>
                                <input class="form-control" type="text" name="stock"
                                    value="{{ $product->stock }}" />
                            </div>
                            
                            <div class="mb-3 col-6">
                                <label for="formFile" class="form-label">Regular Price</label>
                                <input class="form-control" type="number" name="regular_price"
                                    value="{{ $product->regular_price }}" />
                            </div>
                            <div class="mb-3 col-6">
                                <label for="formFile" class="form-label">Sale Price</label>
                                <input class="form-control" type="number" name="sale_price"
                                    value="{{ $product->sale_price }}" />
                            </div>
                            <div class="mb-3 col-6">
                                <label for="formFile" class="form-label">Available Size</label>
                                <select name="size[]" class="form-control size-color" multiple="multiple">
                                    @foreach ($sizes as $item)
                                        <option value="{{ $item->size_name }}" @if (in_array($item->size_name, explode(',', $product->size))) selected @endif>{{ $item->size_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3 col-6">
                                <label for="formFile" class="form-label">Available Color</label>
                                <select name="color[]" class="form-control size-color" multiple="multiple">
                                    @foreach ($colors as $item)
                                        <option value="{{ $item->color_name }}" @if (in_array($item->color_name, explode(',', $product->color))) selected @endif>{{ $item->color_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3 col-6">
                                <label for="formFile" class="form-label">Category</label>
                                <select name="cate_id" class="form-control">
                                    @foreach ($categories as $item)
                                    <option value=""></option>
                                        <option value="{{ $item->id }}"
                                            @if ($item->id == $product->cate_id) selected @endif>
                                            {{ $item->category_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3 col-6">
                                <label for="formFile" class="form-label text-danger">Recommend image size ..x..
                                    pixels.</label>
                                <input class="form-control" type="file" name="thumbnail" />
                                <input class="form-control" type="hidden" name="no_edit_thumbnail" value="{{ $product->thumbnail }}" />
                            </div>
                            <div class="mb-3 col-12">
                                <label for="formFile" class="form-label text-danger">Description</label>
                                <textarea name="description" class="form-control" cols="30" rows="10">{{ $product->description }}</textarea>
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
