@extends('admin.master')

@section('title', __('keywords.salary.index'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <a href="{{ secure_url(route('admin.salaries.create')) }}" class="btn btn-primary">
                    {{ __('keywords.salary.add_new_salary') }} &ThickSpace; <i class="fe fe-plus fa-4x"></i>
                </a>
                <br>
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <br>
                <div class="card shadow">
                    <div class="card-body">
                        <h5 class="card-title" style="display: inline; margin-right: 50px;">
                            {{ __('keywords.salary.index') }}
                        </h5>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th class="text-center text-dark" width="5%">ID</th>
                                    <th class="text-center text-dark">{{ __('keywords.salary.employee') }}</th>
                                    <th class="text-center text-dark">{{ __('keywords.salary.amount') }}</th>
                                    <th class="text-center text-dark">{{ __('keywords.salary.week') }}</th>
                                    <th class="text-center text-dark" width="15%">{{ __('keywords.salary.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($salaries->count() > 0)
                                    @foreach ($salaries as $salary)
                                        <tr>
                                            <td class="text-center">{{ $salary->id }}</td>
                                            <td class="text-center">{{ $salary->employee->name }}</td>
                                            <td class="text-center">{{ $salary->amount }}</td>
                                            <td class="text-center">{{ $salary->week->locale('ar')->translatedFormat('j F Y') }} - {{$salary->week->addWeek()->locale('ar')->translatedFormat('j F Y')}}</td>
                                            <td class="text-center">
                                                <a href="{{ secure_url(route('admin.salaries.edit', ['salary' => $salary])) }}" class="btn btn-success mr-1 p-2" title="{{ __('keywords.edit') }}">
                                                    <i class="fe fe-edit-2"></i>
                                                </a>
                                                <form class="d-inline" action="{{ secure_url(route('admin.salaries.destroy', ['salary' => $salary])) }}" method="post">
                                                    @csrf
                                                    @method('delete')
                                                    <button class="btn btn-danger mr-1 p-2" type="button" onclick="if(confirm('Are you sure you want to delete this salary?')) { this.closest('form').submit(); }" title="{{ __('keywords.delete') }}">
                                                        <i class="fe fe-trash"></i>
                                                    </button>
                                                </form>
                                                <a href="{{ secure_url(route('admin.salaries.show', ['salary' => $salary])) }}" class="btn btn-primary mr-1 p-2" title="{{ __('keywords.view') }}">
                                                    <i class="fe fe-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td class="text-center alert alert-danger" colspan="5">{{ __('keywords.salary.no_salaries_found') }}</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                        {{ $salaries->render('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
