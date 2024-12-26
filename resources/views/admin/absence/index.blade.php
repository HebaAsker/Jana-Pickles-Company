@extends('admin.master')

@section('title', __('keywords.absence.index'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <a href="{{ secure_url(route('admin.absences.create')) }}" class="btn btn-primary mb-3">
                    {{ __('keywords.absence.add_new_absence') }} &ThickSpace; <i class="fe fe-plus fa-4x"></i>
                </a>

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <input type="text" id="employeeSearch" class="form-control mb-3" placeholder="ابحث باسم الموظف...">

                <div class="card shadow">
                    <div class="card-body">
                        <h5 class="card-title" style="display: inline; margin-right: 50px;">
                            {{ __('keywords.absence.index') }}
                        </h5>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th class="text-center text-dark" width="5%">ID</th>
                                    <th class="text-center text-dark">{{ __('keywords.absence.employee') }}</th>
                                    <th class="text-center text-dark">{{ __('keywords.absence.total_absence_days_this_month') }}</th>
                                    <th class="text-center text-dark" width="25%">{{ __('keywords.absence.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody id="absenceBody">
                                @if ($absences->count() > 0)
                                    @foreach ($absences as $absence)
                                        <tr>
                                            <td class="text-center">{{ $absence->id }}</td>
                                            <td class="text-center">{{ $absence->name }}</td>
                                            <td class="text-center">{{ $absence->total_absences }}</td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group" aria-label="Absence Actions">
                                                    <a href="{{ secure_url(route('admin.absences.show', ['absence' => $absence->id])) }}" class="btn btn-primary ml-2 mr-2 p-2" title="{{ __('keywords.show') }}">
                                                        <i class="fe fe-eye"></i>
                                                    </a>
                                                    <a href="{{ secure_url(route('admin.absences.edit', ['absence' => $absence->id])) }}" class="btn btn-success ml-2 mr-2 p-2" title="{{ __('keywords.edit') }}">
                                                        <i class="fe fe-edit-2"></i>
                                                    </a>
                                                    <form class="d-inline" action="{{ secure_url(route('admin.absences.destroy', ['absence' => $absence->id])) }}" method="post">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-danger ml-2 mr-2 p-2" type="button" onclick="if(confirm('Are you sure you want to delete this absence?')) { this.closest('form').submit(); }" title="{{ __('keywords.delete') }}">
                                                            <i class="fe fe-trash-2"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td class="text-center alert alert-danger" colspan="4">{{ __('keywords.absence.no_absences_found') }}</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                        {{ $absences->render('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div>

    <script>
        document.getElementById('employeeSearch').addEventListener('input', function() {
            let query = this.value;

            fetch(`{{ route('admin.absences.search') }}?name=` + query)
                .then(response => response.json())
                .then(data => {
                    let tbody = document.getElementById('absenceBody');
                    tbody.innerHTML = '';

                    data.forEach(absence => {
                        tbody.innerHTML += `
                            <tr>
                                <td class="text-center">${absence.id}</td>
                                <td class="text-center">${absence.name}</td>
                                <td class="text-center">${absence.total_absences}</td>
                                <td class="text-center">
                                    <div class="btn-group" role="group" aria-label="Absence Actions">
                                        <a href="{{ secure_url('admin/absences') }}/${absence.id}" class="btn btn-primary ml-2 mr-2 p-2" title="{{ __('keywords.show') }}">
                                            <i class="fe fe-eye"></i>
                                        </a>
                                        <a href="{{ secure_url('admin/absences') }}/${absence.id}/edit" class="btn btn-success ml-2 mr-2 p-2" title="{{ __('keywords.edit') }}">
                                            <i class="fe fe-edit-2"></i>
                                        </a>
                                        <form class="d-inline" action="{{ secure_url('admin/absences') }}/${absence.id}" method="post">
                                            @csrf
                                            @method('delete')
                                            <button class="btn btn-danger ml-2 mr-2 p-2" type="button" onclick="if(confirm('Are you sure you want to delete this absence?')) { this.closest('form').submit(); }" title="{{ __('keywords.delete') }}">
                                                <i class="fe fe-trash-2"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        `;
                    });
                });
        });
    </script>
@endsection
