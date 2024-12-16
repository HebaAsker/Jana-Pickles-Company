@extends('admin.master')

@section('title', __('keywords.expenses_category.all'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <a href="{{ secure_url(route('admin.expense_categories.create')) }}"
                    class="btn btn-primary">{{ __('keywords.expenses_category.add_new_expense_category') }}</a>
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="card shadow">
                    <div class="card-body">
                        <h5 class="card-title">
                            {{ __('keywords.expenses_category.index') }} </h5>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th class="text-center text-dark" width="5%">ID</th>
                                    <th class="text-center text-dark">{{ __('keywords.expenses_category.name') }}</th>
                                    <th class="text-center text-dark" width="15%">{{ __('keywords.expenses_category.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($expense_categories->count() > 0)
                                    @foreach ($expense_categories as $key => $category)
                                        <tr>
                                            <td class="text-center">{{ $expense_categories->firstItem() + $loop->index }}</td>
                                            <td class="text-center">{{ $category->name }}</td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center">
                                                    <a href="{{ secure_url(route('admin.expense_categories.edit', ['expense_category' => $category->id])) }}" class="btn btn-success mr-2">
                                                        <i class="fe fe-edit-2"></i>
                                                    </a>
                                                    <form class="d-inline" action="{{ secure_url(route('admin.expense_categories.destroy', ['expense_category' => $category->id])) }}" method="post">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-danger" type="button" onclick="if(confirm('Are you sure you want to delete this expense category?')) { this.closest('form').submit(); }">
                                                            <i class="fe fe-trash"></i>
                                                        </button>
                                                    </form>
                                                    <a href="{{ secure_url(route('admin.expense_categories.show', ['expense_category' => $category->id])) }}" class="btn btn-primary ml-2">
                                                        <i class="fe fe-eye"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td class="text-center alert alert-danger" colspan="3">
                                            {{ __('keywords.expenses_category.no_expenses_categories_found') }}
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                        {{ $expense_categories->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
