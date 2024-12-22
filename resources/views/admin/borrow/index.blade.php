@extends('admin.master')

@section('title', __('keywords.borrow.index'))

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">
            <a href="{{ secure_url(route('admin.borrows.create')) }}" class="btn btn-primary mb-3">
                {{ __('keywords.borrow.add_new_borrow') }} &ThickSpace; <i class="fe fe-plus"></i>
            </a>
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">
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
                            @forelse ($borrows as $borrow)
                                @if ($borrow->total_borrows > 0)
                                    <tr>
                                        <td class="text-center">{{ $borrow->id }}</td>
                                        <td class="text-center">{{ $borrow->name }}</td>
                                        <td class="text-center">{{ $borrow->total_borrows }}</td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group" aria-label="borrow Actions">
                                                <a href="{{ secure_url(route('admin.borrows.show', $borrow->id)) }}" 
                                                   class="btn btn-primary p-2" 
                                                   title="{{ __('keywords.show') }}">
                                                    <i class="fe fe-eye"></i>
                                                </a>
                                                <a href="{{ secure_url(route('admin.borrows.edit', $borrow->id)) }}" 
                                                   class="btn btn-success p-2" 
                                                   title="{{ __('keywords.edit') }}">
                                                    <i class="fe fe-edit-2"></i>
                                                </a>
                                                <form action="{{ secure_url(route('admin.borrows.destroy', $borrow->id)) }}" 
                                                      method="post" 
                                                      class="d-inline">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="button" 
                                                            class="btn btn-danger p-2" 
                                                            title="{{ __('keywords.delete') }}"
                                                            onclick="if(confirm('{{ __('keywords.borrow.confirm_delete') }}')) { this.closest('form').submit(); }">
                                                        <i class="fe fe-trash-2"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td class="text-center alert alert-danger" colspan="4">
                                        {{ __('keywords.borrow.no_borrows_found') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-3">
                        {{ $borrows->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
