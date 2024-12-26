@extends('admin.master')

@section('title', __('keywords.employee.index'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <a href="{{ secure_url(route('admin.employees.create')) }}" class="btn btn-primary mb-3">
                    {{ __('keywords.employee.add_new_employee') }} &ThickSpace; <i class="fe fe-user-plus fa-4x"></i>
                </a>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="card shadow">
                    <div class="card-body">
                        <h5 class="card-title" style="display: inline;">{{ __('keywords.employee.index') }}</h5>
                        <input type="text" id="search" class="form-control mb-3" style="margin-top: 16px;" placeholder="ابحث بالاسم...">

                        <table class="table table-hover" id="employeeTable">
                            <thead>
                                <tr>
                                    <th class="text-center text-dark" width="5%">ID</th>
                                    <th class="text-center text-dark">{{ __('keywords.employee.name') }}</th>
                                    <th class="text-center text-dark">{{ __('keywords.employee.address') }}</th>
                                    <th class="text-center text-dark">{{ __('keywords.employee.phone') }}</th>
                                    <th class="text-center text-dark">{{ __('keywords.employee.salary') }}</th>
                                    <th class="text-center text-dark" width="15%">{{ __('keywords.employee.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody id="employeeBody">
                                @foreach ($employees as $key => $employee)
                                    <tr>
                                        <td class="text-center">{{ $employees->firstItem() + $loop->index }}</td>
                                        <td class="text-center">{{ $employee->name }}</td>
                                        <td class="text-center">{{ $employee->address }}</td>
                                        <td class="text-center">{{ $employee->phone }}</td>
                                        <td class="text-center">{{ $employee->salary }}</td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group" aria-label="Employee Actions">
                                                <a href="{{ secure_url(route('admin.employees.edit', ['employee' => $employee])) }}" class="btn btn-success mr-2" data-toggle="tooltip" title="{{ __('keywords.edit') }}">
                                                    <i class="fe fe-edit-2"></i>
                                                </a>
                                                <form class="d-inline" action="{{ secure_url(route('admin.employees.destroy', ['employee' => $employee])) }}" method="post">
                                                    @csrf
                                                    @method('delete')
                                                    <button class="btn btn-danger mr-2" type="button" onclick="if(confirm('Are you sure you want to delete this employee?')) { this.closest('form').submit(); }" data-toggle="tooltip" title="{{ __('keywords.delete') }}">
                                                        <i class="fe fe-user-x"></i>
                                                    </button>
                                                </form>
                                                <a href="{{ secure_url(route('admin.employees.show', ['employee' => $employee])) }}" class="btn btn-primary" data-toggle="tooltip" title="{{ __('keywords.show') }}">
                                                    <i class="fe fe-eye"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $employees->render('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('search').addEventListener('input', function() {
            let query = this.value;

            fetch(`{{ route('admin.employees.search') }}?query=` + query)
                .then(response => response.json())
                .then(data => {
                    let tbody = document.getElementById('employeeBody');
                    tbody.innerHTML = '';

                    data.forEach(employee => {
                        tbody.innerHTML += `
                            <tr>
                                <td class="text-center">${employee.id}</td>
                                <td class="text-center">${employee.name}</td>
                                <td class="text-center">${employee.address}</td>
                                <td class="text-center">${employee.phone}</td>
                                <td class="text-center">${employee.salary}</td>
                                <td class="text-center">
                                    <div class="btn-group" role="group" aria-label="Employee Actions">
                                        <a href="{{ secure_url('admin/employees') }}/${employee.id}/edit" class="btn btn-success mr-2" data-toggle="tooltip" title="{{ __('keywords.edit') }}">
                                            <i class="fe fe-edit-2"></i>
                                        </a>
                                        <form class="d-inline" action="{{ secure_url('admin/employees') }}/${employee.id}" method="post">
                                            @csrf
                                            @method('delete')
                                            <button class="btn btn-danger mr-2" type="button" onclick="if(confirm('Are you sure you want to delete this employee?')) { this.closest('form').submit(); }" data-toggle="tooltip" title="{{ __('keywords.delete') }}">
                                                <i class="fe fe-user-x"></i>
                                            </button>
                                        </form>
                                        <a href="{{ secure_url('admin/employees') }}/${employee.id}" class="btn btn-primary" data-toggle="tooltip" title="{{ __('keywords.show') }}">
                                            <i class="fe fe-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        `;
                    });
                });
        });
    </script>
@endsection
