@extends('admin.master')
@section('title', __('keywords.client.index'))
@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <a href="{{ secure_url(route('admin.client.create')) }}"
                    class="btn btn-primary">{{ __('keywords.client.add_new_client') }} &ThickSpace; <i
                        class="fe fe-user-plus fa-4x"></i>
                </a>
                <div class="card shadow">
                    <div class="card-body">
                        <h5 class="card-title" style="display: inline; margin-right: 50px;">
                            {{ __('keywords.client.index') }}</h5>
                        <table id="ClientsTable" class="table table-hover display">
                            <thead>
                                <tr>
                                    <th class="text-center" width="5%">ID</th>
                                    <th class="text-center">{{ __('keywords.client.name') }}</th>
                                    <th class="text-center">{{ __('keywords.client.phone') }}</th>
                                    <th class="text-center">{{ __('keywords.client.address') }}</th>
                                    <th class="text-center" width="15%">{{ __('keywords.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody> <!-- Ensure there is a tbody element to hold the rows -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            var isArabic = $('html').attr('dir') === 'rtl';
            console.log(isArabic);
            $('#ClientsTable').DataTable({
                ajax: '/api/clients',
                language: isArabic ? {
                    url: '//cdn.datatables.net/plug-ins/1.10.25/i18n/Arabic.json'
                } : {},
                initComplete: function() {
                    if (isArabic) {
                        $('.dt-layout-row').css({
                            'flex-direction': 'row-reverse',
                            'justify-content': 'space-between',
                            'align-items': 'center'
                        });

                        $('.dt-layout-cell.jui.dt-layout-start').css({
                            'text-align': 'left',
                            'direction': 'ltr'
                        });

                        $('.dt-layout-cell.dt-layout-end').css({
                            'text-align': 'right',
                            'direction': 'rtl'
                        });
                    }
                },
                columns: [{
                        data: 'id',
                        className: isArabic ? 'text-right' : 'text-left'
                    },
                    {
                        data: 'name',
                        className: isArabic ? 'text-right' : 'text-left'
                    },
                    {
                        data: 'phone',
                        className: isArabic ? 'text-right' : 'text-left'
                    },
                    {
                        data: 'address',
                        className: isArabic ? 'text-right' : 'text-left'
                    },
                    {
                        data: null,
                        className: 'text-center',
                        render: function(data, type, row) {
                            return `
                                <a href="${'client/' + row.id + '/edit'}">
                                    <i class="fe fe-edit-2 btn btn-success mr-2"></i>
                                </a>
                            `;
                        }
                    }
                ]
            });
        });
    </script>
@endpush
