@extends('admin.master')

@section('title', __('keywords.product.all'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <a href="{{ secure_url(route('admin.products.create')) }}" class="btn btn-primary mb-2">
                    {{ __('keywords.product.add_new_product') }}
                </a>

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <h5 class="card-title">{{ __('keywords.product.index') }}</h5>
                        <table class="table table-hover" id="productsTable">
                            <thead>
                                <tr>
                                    <th class="text-center text-dark" width="5%">ID</th>
                                    <th class="text-center text-dark">{{ __('keywords.product.name') }}</th>
                                    <th class="text-center text-dark">{{ __('keywords.product.category') }}</th>
                                    <th class="text-center text-dark">سعة المنتج</th>
                                    <th class="text-center text-dark">{{ __('keywords.product.quantity') }}</th>
                                    <th class="text-center text-dark" width="15%">{{ __('keywords.product.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody id="products-tbody">
                                @if ($products->count() > 0)
                                    @foreach ($products as $product)
                                        <tr>
                                            <td class="text-center">{{ $product->id }}</td>
                                            <td class="text-center">{{ $product->name }}</td>
                                            <td class="text-center">{{ $product->category->name }}</td>
                                            <td class="text-center">{{ $product->subcategory->capacity }}</td>
                                            <td class="text-center">{{ $product->quantity }}</td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center">
                                                    <a href="{{ secure_url(route('admin.products.edit', ['product' => $product])) }}" class="btn btn-success mr-2">
                                                        <i class="fe fe-edit-2"></i>
                                                    </a>
                                                    <form class="d-inline" action="{{ secure_url(route('admin.products.destroy', ['product' => $product])) }}" method="post">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-danger" type="button" onclick="if(confirm('Are you sure you want to delete this product?')) { this.closest('form').submit(); }">
                                                            <i class="fe fe-trash"></i>
                                                        </button>
                                                    </form>
                                                    <a href="{{ secure_url(route('admin.products.show', ['product' => $product])) }}" class="btn btn-primary ml-2">
                                                        <i class="fe fe-eye"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td class="text-center alert alert-danger" colspan="7">
                                            {{ __('keywords.product.no_products_found') }}
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                {{ $products->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
