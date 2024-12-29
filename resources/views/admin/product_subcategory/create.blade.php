@extends('admin.master')

@section('title', __('keywords.subcategory.add_new_subcategory'))

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">
            <h5 class="mb-4">{{ __('keywords.subcategory.add_new_subcategory') }}</h5>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card shadow mb-4">
                <div class="card-body">
                    <form action="{{ secure_url(route('admin.subcategories.store')) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="category_id">{{ __('keywords.subcategory.category') }}</label>
                            <select name="category_id" id="category_id" class="form-control" required>
                                <option value="">{{ __('keywords.select_category') }}</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="capacity">سعة المنتج</label>
                            <input type="text" name="capacity" id="capacity" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary">{{ __('keywords.subcategory.submit') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
