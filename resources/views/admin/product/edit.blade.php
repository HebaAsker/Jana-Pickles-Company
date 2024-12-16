@extends('admin.master')

@section('title', __('keywords.product.edit_product'))

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">
            <h2>{{ __('keywords.product.edit_product') }}</h2>
            <div class="card shadow">
                <div class="card-body">
                    <form action="{{ secure_url(route('admin.products.update', $product->id)) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group mb-4">
                                    <label>{{ __('keywords.product.category') }}</label>
                                    <select name="category_id" id="categorySelect" class="form-control" required>
                                        <option value="">{{ __('keywords.product.select_category') }}</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" {{ $category->id == $product->category_id ? 'selected' : '' }}>{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group mb-4">
                                    <label>{{ __('keywords.product.name') }}</label>
                                    <input placeholder="{{ __('keywords.product.name') }}" name="name" type="text" class="form-control" value="{{ old('name', $product->name) }}" required>
                                    @error('name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group mb-4">
                                    <label>{{ __('keywords.product.quantity') }}</label>
                                    <input placeholder="{{ __('keywords.product.quantity') }}" name="quantity" type="number" class="form-control" value="{{ old('quantity', $product->quantity) }}" required>
                                    @error('quantity')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group mb-4">
                                    <label>{{ __('keywords.product.price') }}</label>
                                    <input placeholder="{{ __('keywords.product.price') }}" name="price" type="number" step="0.01" class="form-control" value="{{ old('price', $product->price) }}" required>
                                    @error('price')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <button type="submit" class="btn mb-2 btn-primary">{{ __('keywords.save') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
