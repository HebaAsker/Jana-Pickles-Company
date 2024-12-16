@extends('admin.master')

@section('title', __('keywords.client.update'))

@section('content')
    <div class="container-fluid">
        <h2>{{ __('keywords.client.update') }}</h2>
        <div class="row justify-content-center">

            <div class="col-12">
                <div class="card shadow">
                    <div class="card-body">
                        <form action="{{ secure_url(route('admin.client.update', ['client' => $client])) }}" method="post"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-4">
                                        <label>{{ __('keywords.client.name') }}</label>
                                        <input placeholder="{{ __('keywords.client.name') }}" name="name" type="text"
                                            class="form-control" value="{{ $client->name }}">
                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-4">
                                        <label>{{ __('keywords.client.address') }}</label>
                                        <input type="text" id="address" name="address" required
                                            placeholder="{{ __('keywords.client.address') }}" class="form-control"  value="{{ $client->address }}">
                                        @error('address')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-4">
                                        <label>{{ __('keywords.client.phone') }}</label>
                                        <input type="text" id="phone" name="phone"
                                            pattern="^(\+201|01|00201|201)[0-2,5]{1}[0-9]{8}$" required
                                            placeholder="{{ __('keywords.client.phone') }}" class="form-control"
                                            value="{{ $client->phone }}">
                                        @error('phone')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div> <!-- /.col -->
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
