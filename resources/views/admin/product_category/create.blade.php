@extends('admin.master')

@section('title', __('keywords.product_category.add_new_category'))

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <h5 class="card-title">{{ __('keywords.product_category.add_new_category') }}</h5>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ secure_url(route('admin.categories.store')) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="name">{{ __('keywords.product_category.name') }}</label>
                            <input type="text" name="name" id="name" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary">{{ __('keywords.save') }}</button>
                        <a href="{{ secure_url(route('admin.categories.index')) }}"></a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
