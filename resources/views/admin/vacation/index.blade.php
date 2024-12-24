@extends('admin.master')

@section('title', __('keywords.vacation.index'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <a href="{{ secure_url(route('admin.vacations.create')) }}" class="btn btn-primary mb-3">
                    {{ __('keywords.vacation.add_new_vacation') }} &ThickSpace; <i class="fe fe-plus fa-4x"></i>
                </a>
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="card shadow">
                    <div class="card-body">
                        <h5 class="card-title" style="display: inline; margin-right: 50px;">
                            {{ __('keywords.vacation.index') }}
                        </h5>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th class="text-center text-dark" width="5%">ID</th>
                                    <th class="text-center text-dark">{{ __('keywords.vacation.employee') }}</th>
                                    <th class="text-center text-dark">{{ __('keywords.vacation.total_vacation_days_this_month') }}</th>
                                    <th class="text-center text-dark" width="25%">{{ __('keywords.vacation.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($vacations->count() > 0)
                                    @foreach ($vacations as $vacation)
                                        <tr>
                                            <td class="text-center">{{ $vacation->id }}</td> <!-- Employee ID -->
                                            <td class="text-center">{{ $vacation->name }}</td> <!-- Employee Name -->
                                            <td class="text-center">{{ $vacation->total_vacations }}</td> <!-- Total vacation Days -->
                                            <td class="text-center">
                                                <div class="btn-group" role="group" aria-label="vacation Actions">
                                                    <a href="{{ secure_url(route('admin.vacations.show', ['vacation' => $vacation->id])) }}" class="btn btn-primary ml-2 mr-2 p-2" title="{{ __('keywords.show') }}">
                                                        <i class="fe fe-eye"></i>
                                                    </a>
                                                    <a href="{{ secure_url(route('admin.vacations.edit', ['vacation' => $vacation->id])) }}" class="btn btn-success ml-2 mr-2 p-2" title="{{ __('keywords.edit') }}">
                                                        <i class="fe fe-edit-2"></i>
                                                    </a>
                                                    <form class="d-inline" action="{{ secure_url(route('admin.vacations.destroy', ['vacation' => $vacation->id])) }}" method="post">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-danger ml-2 mr-2 p-2" type="button" onclick="if(confirm('Are you sure you want to delete this vacation?')) { this.closest('form').submit(); }" title="{{ __('keywords.delete') }}">
                                                            <i class="fe fe-trash-2"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td class="text-center alert alert-danger" colspan="4">{{ __('keywords.vacation.no_vacations_found') }}</td>
                                    </tr>
                                @endif
                            </tbody>

                        </table>
                        {{ $vacations->render('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div>
@endsection
