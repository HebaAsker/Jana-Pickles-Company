@extends('admin.master')

@section('title', __('keywords.product_category.all'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <a href="{{ secure_url(route('admin.categories.create')) }}" class="btn btn-primary mb-2">
                    {{ __('keywords.product_category.add_new_category') }}
                </a>

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <h5 class="card-title">{{ __('keywords.product_category.index') }}</h5>
                        <table class="table table-hover" id="categoriesTable">
                            <thead>
                                <tr>
                                    <th class="text-center text-dark" width="5%">ID</th>
                                    <th class="text-center text-dark">{{ __('keywords.product_category.name') }}</th>
                                    <th class="text-center text-dark" width="15%">{{ __('keywords.product_category.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody id="categories-tbody">
                                @if ($categories->count() > 0)
                                    @foreach ($categories as $category)
                                        <tr>
                                            <td class="text-center">{{ $category->id }}</td>
                                            <td class="text-center">{{ $category->name }}</td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center">
                                                    <a href="{{ secure_url(route('admin.categories.edit', ['category' => $category])) }}"
                                                        class="btn btn-success mr-2">
                                                        <i class="fe fe-edit-2"></i>
                                                    </a>
                                                    <form class="d-inline"
                                                        action="{{ secure_url(route('admin.categories.destroy', ['category' => $category])) }}"
                                                        method="post">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-danger" type="button"
                                                            onclick="if(confirm('Are you sure you want to delete this category?')) { this.closest('form').submit(); }">
                                                            <i class="fe fe-trash"></i>
                                                        </button>
                                                    </form>
                                                    <a href="{{ secure_url(route('admin.categories.show', ['category' => $category])) }}"
                                                        class="btn btn-primary ml-2">
                                                        <i class="fe fe-eye"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td class="text-center alert alert-danger" colspan="3">
                                            {{ __('keywords.product_category.no_categories_found') }}
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                {{ $categories->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
