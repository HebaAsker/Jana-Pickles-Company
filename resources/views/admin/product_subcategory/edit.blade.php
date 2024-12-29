@extends('admin.master')

@section('title', __('keywords.subcategory.update'))

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">
            <h5 class="mb-4">{{ __('keywords.subcategory.update') }}</h5>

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
                    <form action="{{ secure_url(route('admin.subcategories.update', $subcategory)) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="capacity">سعة الفئة</label>
                            <input type="text" name="capacity" id="capacity" class="form-control" value="{{ $subcategory->capacity }}">
                        </div>
                        <div class="form-group">
                            <label for="category_id">{{ __('keywords.subcategory.category') }}</label>
                            <select name="category_id" id="category_id" class="form-control" required>
                                <option value="">{{ __('keywords.select_category') }}</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ $subcategory->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">{{ __('keywords.subcategory.update') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
