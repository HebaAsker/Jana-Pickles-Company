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

                <!-- Date Search Input -->
                <input type="date" id="dateSearch" class="form-control mb-3" placeholder="Search by date...">

                <div class="card shadow">
                    <div class="card-body">
                        <h5 class="card-title" style="display: inline; margin-right: 50px;">
                            {{ __('keywords.salary.index') }}
                        </h5>
                        <table class="table table-hover" id="salaryTable">
                            <thead>
                                <tr>
                                    <th class="text-center text-dark" width="5%">ID</th>
                                    <th class="text-center text-dark">{{ __('keywords.salary.employee') }}</th>
                                    <th class="text-center text-dark">{{ __('keywords.salary.amount') }}</th>
                                    <th class="text-center text-dark">{{ __('keywords.salary.week') }}</th>
                                    <th class="text-center text-dark" width="15%">{{ __('keywords.salary.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody id="salaryBody">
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
                            </tbody>
                        </table>
                        {{ $salaries->render('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('dateSearch').addEventListener('input', function() {
            let date = this.value;

            fetch(`{{ route('admin.salaries.search') }}?date=` + date)
                .then(response => response.json())
                .then(data => {
                    let tbody = document.getElementById('salaryBody');
                    tbody.innerHTML = '';

                    data.forEach(salary => {
                        tbody.innerHTML += `
                            <tr>
                                <td class="text-center">${salary.id}</td>
                                <td class="text-center">${salary.employee.name}</td>
                                <td class="text-center">${salary.amount}</td>
                                <td class="text-center">${new Date(salary.week).toLocaleDateString('ar-EG')} - ${new Date(new Date(salary.week).getTime() + 7 * 24 * 60 * 60 * 1000).toLocaleDateString('ar-EG')}</td>
                                <td class="text-center">
                                    <a href="{{ secure_url('admin/salaries') }}/${salary.id}/edit" class="btn btn-success mr-1 p-2" title="{{ __('keywords.edit') }}">
                                        <i class="fe fe-edit-2"></i>
                                    </a>
                                    <form class="d-inline" action="{{ secure_url('admin/salaries') }}/${salary.id}" method="post">
                                        @csrf
                                        @method('delete')
                                        <button class="btn btn-danger mr-1 p-2" type="button" onclick="if(confirm('Are you sure you want to delete this salary?')) { this.closest('form').submit(); }" title="{{ __('keywords.delete') }}">
                                            <i class="fe fe-trash"></i>
                                        </button>
                                    </form>
                                    <a href="{{ secure_url('admin/salaries') }}/${salary.id}" class="btn btn-primary mr-1 p-2" title="{{ __('keywords.view') }}">
                                        <i class="fe fe-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        `;
                    });
                });
        });
    </script>
@endsection
