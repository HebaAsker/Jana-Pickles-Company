@extends('admin.master')

@section('title', __('keywords.subcategory.all'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <a href="{{ secure_url(route('admin.subcategories.create')) }}" class="btn btn-primary mb-2">
                    {{ __('keywords.subcategory.add_new_subcategory') }}
                </a>

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <h5 class="card-title">{{ __('keywords.subcategory.index') }}</h5>
                        <table class="table table-hover" id="subcategoriesTable">
                            <thead>
                                <tr>
                                    <th class="text-center text-dark" width="5%">ID</th>
                                    <th class="text-center text-dark">{{ __('keywords.subcategory.category') }}</th>
                                    <th class="text-center text-dark">سعة الفئة</th>
                                    <th class="text-center text-dark" width="15%">
                                        {{ __('keywords.subcategory.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody id="subcategories-tbody">
                                @if ($sub_categories->count() > 0)
                                    @foreach ($sub_categories as $subcategory)
                                        <tr>
                                            <td class="text-center">{{ $subcategory->id }}</td>
                                            <td class="text-center">{{ $subcategory->category->name ?? 'N/A' }}</td>
                                            <td class="text-center">{{ $subcategory->capacity }}</td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center">
                                                    <a href="{{ secure_url(route('admin.subcategories.edit', ['subcategory' => $subcategory])) }}"
                                                        class="btn btn-success mr-2">
                                                        <i class="fe fe-edit-2"></i>
                                                    </a>
                                                    <form class="d-inline"
                                                        action="{{ secure_url(route('admin.subcategories.destroy', ['subcategory' => $subcategory])) }}"
                                                        method="post">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-danger" type="button"
                                                            onclick="if(confirm('Are you sure you want to delete this subcategory?')) { this.closest('form').submit(); }">
                                                            <i class="fe fe-trash"></i>
                                                        </button>
                                                    </form>
                                                    <a href="{{ secure_url(route('admin.subcategories.show', ['subcategory' => $subcategory])) }}"
                                                        class="btn btn-primary ml-2">
                                                        <i class="fe fe-eye"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td class="text-center alert alert-danger" colspan="4">
                                            {{ __('keywords.subcategory.no_subcategories_found') }}
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                {{ $sub_categories->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
