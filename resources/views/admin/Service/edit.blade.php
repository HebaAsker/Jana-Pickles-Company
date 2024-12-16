@extends('admin.master')

@section('title', __('keywords.services.update'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">

            <div class="col-12">
                <h2>{{ __('keywords.services.update') }}</h2>
                <div class="card shadow">
                    <div class="card-body">
                        <form action="{{ secure_url(route('admin.service.update',['service'=>$service])) }}" method="post"
                            enctype="multipart/form-data">
                            @csrf
                            @method("PUT")
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-4">
                                        <label>{{ __('keywords.services.name') }}</label>
                                        <input placeholder="{{ __('keywords.services.name') }}" name="name"
                                            type="text" class="form-control" value="{{ $service->name }}">
                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group mb-4">
                                        <label>{{ __('keywords.services.price') }}</label>
                                        <input placeholder="{{ __('keywords.services.price') }}" name="price"
                                            type="number" min="0" class="form-control" value="{{ $service->price }}">
                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group mb-4">
                                        <label>{{ __('keywords.category.name') }}</label>
                                        <select name="category_id" id="Category" class="form-control">
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}" {{ ($category->id == $service->Category->id) ? 'selected' : '' }}>{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('category')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <button type="sumbit" class="btn mb-2 btn-primary">{{ __('keywords.update') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
