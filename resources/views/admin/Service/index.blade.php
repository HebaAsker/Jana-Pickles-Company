@extends('admin.master')

@section('title', __('keywords.services.all'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <a href="{{ secure_url(route('admin.service.create')) }}" style="margin-bottom: 10px"
                    class="btn btn-primary">{{ __('keywords.services.add_new_service') }}</a>
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="card shadow">
                    <div class="card-body">
                        <h5 class="card-title">
                            {{ __('keywords.services.index') }}</h5>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th class="text-center text-dark" width="5%">ID</th>
                                    <th class="text-center text-dark">{{ __('keywords.services.name') }}</th>
                                    <th class="text-center text-dark">{{ __('keywords.services.price') }}</th>
                                    <th class="text-center text-dark">{{ __('keywords.category.name') }}</th>
                                    <th class="text-center text-dark" width="15%">{{ __('keywords.services.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($services) > 0)
                                    @foreach ($services as $key => $service)
                                        <tr>
                                            <td class="text-center">{{ $services->firstItem() + $loop->index }}</td>
                                            <td class="text-center">{{ $service->name }}</td>
                                            <td class="text-center">{{ $service->price }}</td>
                                            <td class="text-center">{{ $service->Category->name }}</td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group" aria-label="Service Actions">
                                                    <a href="{{ secure_url(route('admin.service.edit', ['service' => $service])) }}" class="btn btn-success mr-2" data-toggle="tooltip" title="{{ __('keywords.edit') }}">
                                                        <i class="fe fe-edit-2"></i>
                                                    </a>
                                                    <form class="d-inline" action="{{ secure_url(route('admin.service.destroy', ['service' => $service])) }}" method="post">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-danger mr-2" type="button" onclick="if(confirm('Are you sure you want to delete this service?')) { this.closest('form').submit(); }" data-toggle="tooltip" title="{{ __('keywords.delete') }}">
                                                            <i class="fe fe-trash"></i>
                                                        </button>
                                                    </form>
                                                    <a href="{{ secure_url(route('admin.service.show', ['service' => $service])) }}" class="btn btn-primary" data-toggle="tooltip" title="{{ __('keywords.show') }}">
                                                        <i class="fe fe-eye"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td class="text-center alert alert-danger" colspan="5">
                                            {{ __('keywords.services.no_services_found') }}
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                        {{ $services->render('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div>
@endsection
