@extends('admin.master')

@section('title', __('keywords.category.update'))

@section('content')
    <div class="container-fluid">
        <h2>{{ __('keywords.category.update') }}</h2>
        <div class="row justify-content-center">

            <div class="col-12">
                <div class="card shadow">
                    <div class="card-body">
                        <form action="{{ secure_url(route('admin.category.update', ["category"=>$category])) }}" method="post"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-4">
                                        <label>{{ __('keywords.category.name') }}</label>
                                        <input placeholder="{{ __('keywords.category.name') }}" name="name" type="text"
                                            class="form-control" value="{{ $category->name }}">
                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                <div class="col-md-12">
                                    <button type="sumbit" class="btn mb-2 btn-primary">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
