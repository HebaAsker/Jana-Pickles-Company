@extends('admin.master')

@section('title', __('keywords.borrow.index'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <a href="{{ secure_url(route('admin.borrows.create')) }}" class="btn btn-primary mb-3">
                    {{ __('keywords.borrow.add_new_borrow') }} &ThickSpace; <i class="fe fe-plus fa-4x"></i>
                </a>
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="card shadow">
                    <div class="card-body">
                        <h5 class="card-title" style="display: inline; margin-right: 50px;">
                            {{ __('keywords.borrow.index') }}
                        </h5>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th class="text-center text-dark" width="5%">ID</th>
                                    <th class="text-center text-dark">{{ __('keywords.borrow.employee') }}</th>
                                    <th class="text-center text-dark">{{ __('keywords.borrow.total_borrow_days_this_month') }}</th>
                                    <th class="text-center text-dark" width="25%">{{ __('keywords.borrow.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($borrows->count() > 0)
                                    @foreach ($borrows as $borrow)
                                        <tr>
                                            <td class="text-center">{{ $borrow->id }}</td> <!-- Employee ID -->
                                            <td class="text-center">{{ $borrow->name }}</td> <!-- Employee Name -->
                                            <td class="text-center">{{ $borrow->total_borrows }}</td> <!-- Total borrow Days -->
                                            <td class="text-center">
                                                <div class="btn-group" role="group" aria-label="borrow Actions">
                                                    <a href="{{ secure_url(route('admin.borrows.show', ['borrow' => $borrow->id])) }}" class="btn btn-primary ml-2 mr-2 p-2" title="{{ __('keywords.show') }}">
                                                        <i class="fe fe-eye"></i>
                                                    </a>
                                                    <a href="{{ secure_url(route('admin.borrows.edit', ['borrow' => $borrow->id])) }}" class="btn btn-success ml-2 mr-2 p-2" title="{{ __('keywords.edit') }}">
                                                        <i class="fe fe-edit-2"></i>
                                                    </a>
                                                    <form class="d-inline" action="{{ secure_url(route('admin.borrows.destroy', ['borrow' => $borrow->id])) }}" method="post">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-danger ml-2 mr-2 p-2" type="button" onclick="if(confirm('Are you sure you want to delete this borrow?')) { this.closest('form').submit(); }" title="{{ __('keywords.delete') }}">
                                                            <i class="fe fe-trash-2"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td class="text-center alert alert-danger" colspan="4">{{ __('keywords.borrow.no_borrows_found') }}</td>
                                    </tr>
                                @endif
                            </tbody>

                        </table>
                        {{ $borrows->links() }} <!-- Pagination links -->
                    </div>
                </div>
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div>
@endsection
