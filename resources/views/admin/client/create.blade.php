@extends('admin.master')

@section('title', __('keywords.client.add_new_client'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">

            <div class="col-12">
                <h2>{{ __('keywords.client.add_new_client') }}</h2>
                <div class="card shadow">
                    <div class="card-body">
                        <form action="{{ secure_url(route('admin.client.store')) }}" method="post"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-4">
                                        <label>{{ __('keywords.client.name') }}</label>
                                        <input placeholder="{{ __('keywords.client.name') }}" name="name" type="text"
                                            class="form-control">
                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-4">
                                        <label>{{ __('keywords.client.phone') }}</label>
                                        <input type="text" id="phone" name="phone"
                                            pattern="^(\+201|01|00201|201)[0-2,5]{1}[0-9]{8}$" required
                                            placeholder="{{ __('keywords.client.phone') }}" class="form-control">
                                        @error('phone')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-4">
                                        <label>{{ __('keywords.client.address') }}</label>
                                        <input type="text" id="address" name="address" required
                                            placeholder="{{ __('keywords.client.address') }}" class="form-control">
                                        @error('adress')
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
