@extends('admin.master')

@section('title', __('keywords.product_category.update'))

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <h5 class="card-title">{{ __('keywords.product_category.update') }}</h5>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ secure_url(route('admin.categories.update', ['category' => $category])) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="name">{{ __('keywords.product_category.name') }}</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $category->name) }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary">{{ __('keywords.product_category.update') }}</button>
                        <a href="{{ secure_url(route('admin.categories.index')) }}"></a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
