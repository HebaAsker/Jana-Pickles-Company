@extends('admin.master')

@section('title', __('keywords.category.index'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <a href="{{ secure_url(route('admin.category.create')) }}" style="margin-bottom: 10px"
                    class="btn btn-primary">{{ __('keywords.category.add_new_category') }}</a>
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="card shadow">
                    <div class="card-body">
                        <h5 class="card-title">
                            {{ __('keywords.category.index') }}</h5>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th class="text-center text-dark" width="5%">ID</th>
                                    <th class="text-center text-dark">{{ __('keywords.category.name') }}</th>
                                    <th class="text-center text-dark" width="15%">{{ __('keywords.category.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($categories) > 0)
                                    @foreach ($categories as $key => $category)
                                        <tr>
                                            <td class="text-center">{{ $categories->firstItem() + $loop->index }}</td>
                                            <td class="text-center">{{ $category->name }}</td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group" aria-label="Category Actions">
                                                    <a href="{{ secure_url(route('admin.category.edit', ['category' => $category])) }}" class="btn btn-success mr-2" data-toggle="tooltip" title="{{ __('keywords.edit') }}">
                                                        <i class="fe fe-edit-2"></i>
                                                    </a>
                                                    <form class="d-inline" action="{{ secure_url(route('admin.category.destroy', ['category' => $category])) }}" method="post">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-danger mr-2" type="button" onclick="if(confirm('Are you sure you want to delete this category?')) { this.closest('form').submit(); }" data-toggle="tooltip" title="{{ __('keywords.delete') }}">
                                                            <i class="fe fe-trash"></i>
                                                        </button>
                                                    </form>
                                                    <a href="{{ secure_url(route('admin.category.show', ['category' => $category])) }}" class="btn btn-primary" data-toggle="tooltip" title="{{ __('keywords.show') }}">
                                                        <i class="fe fe-eye"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td class="text-center alert alert-danger" colspan="3">
                                            {{ __('keywords.category.no_categories_found') }}
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                        {{ $categories->render('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div>
@endsection
