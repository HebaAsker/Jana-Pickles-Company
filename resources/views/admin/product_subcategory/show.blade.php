@extends('admin.master')

@section('title', __('keywords.subcategory.show_subcategory'))

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">
            <h2>{{ __('keywords.subcategory.subcategory_details') }}</h2>
            <div class="card shadow">
                <div class="card-body">
                    <div class="mb-4">
                        <h3>{{ __('keywords.subcategory.category') }} : {{ $subcategory->category->name }}</h3>
                    </div>
                    <div class="mb-4">
                        <h3>سعة الفئة : {{ $subcategory->capacity }}</h3>
                    </div>
                    <a href="{{ secure_url(route('admin.subcategories.index')) }}" class="btn btn-secondary">
                         {{ __('keywords.Back_to') . " " . __('keywords.subcategory.index') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
