@extends('admin.master')

@section('title', __('keywords.category.add_new_category'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">

            <div class="col-12">
                <h2>{{  __('keywords.category.add_new_category') }}</h2>
                <div class="card shadow">
                    <div class="card-body">
                        <form action="{{ secure_url(route('admin.category.store')) }}" method="post"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-4">
                                        <label>{{ __('keywords.category.name') }}</label>
                                        <input placeholder="{{ __('keywords.category.name') }}" name="name" type="text"
                                            class="form-control">
                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div> <!-- /.col -->
                                <div class="col-md-12">
                                    <button type="sumbit" class="btn mb-2 btn-primary">{{ __('keywords.save') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
