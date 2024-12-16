@extends('admin.master')

@section('title', __('keywords.payment.name'))

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <a href="{{ secure_url(route('admin.payment.create')) }}" style="margin-bottom: 10px"
                    class="btn btn-primary">{{ __('keywords.payment.add') }}</a>
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="card shadow">
                    <div class="card-body">
                        <h5 class="card-title">
                            {{ __('keywords.payment.name') }}</h5>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th class="text-center text-dark" width="5%">ID</th>
                                    <th class="text-center text-dark">{{ __('keywords.payment.client_name') }}</th>
                                    <th class="text-center text-dark">{{ __('keywords.payment.category_name') }}</th>
                                    <th class="text-center text-dark">{{ __('keywords.payment.service_name') }}</th>
                                    <th class="text-center text-dark">{{ __('keywords.payment.price') }}</th>
                                    <th class="text-center text-dark">{{ __('keywords.payment.date') }}</th>
                                    <th class="text-center text-dark" width="15%">{{ __('keywords.services.actions') }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($payments) > 0)
                                    @foreach ($payments as $key => $payment)
                                        <tr>
                                            <td class="text-center">{{ $payments->firstItem() + $loop->index }}</td>
                                            <td class="text-center">{{ $payment->client->name }}</td>
                                            <td class="text-center">{{ $payment->category->name }}</td>
                                            <td class="text-center">{{ $payment->service->name }}</td>
                                            <td class="text-center">{{ $payment->price . ' ' . __('keywords.currency') }}
                                            </td>
                                            <td class="text-center">{{ $payment->created_at }}</td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group" aria-label="Payment Actions">
                                                    <a href="{{ secure_url(route('admin.payment.edit', ['payment' => $payment])) }}"
                                                        class="btn btn-success mr-2" data-toggle="tooltip"
                                                        title="{{ __('keywords.edit') }}">
                                                        <i class="fe fe-edit-2"></i>
                                                    </a>
                                                    <a href="{{ secure_url(route('admin.payment.show', ['payment' => $payment])) }}"
                                                        class="btn btn-primary mr-2" data-toggle="tooltip"
                                                        title="{{ __('keywords.show') }}">
                                                        <i class="fe fe-eye fa-2x"></i>
                                                    </a>
                                                    {{-- <button class="btn btn-info mr-2" onclick="printReceipt({{ $payment->id }})" data-toggle="tooltip" title="{{ __('keywords.print') }}">
                                                        <i class="fe fe-printer fa-2x"></i>
                                                    </button> --}}
                                                    <form class="d-inline"
                                                        action="{{ secure_url(route('admin.payment.destroy', ['payment' => $payment])) }}"
                                                        method="post">
                                                        @csrf
                                                        @method('delete')
                                                        <button class="btn btn-danger" type="button"
                                                            onclick="if(confirm('Are you sure you want to delete this payment?')) { this.closest('form').submit(); }">
                                                            <i class="fe fe-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td class="text-center alert alert-danger" colspan="7">
                                            {{ __('keywords.payment.no_payments_found') }}
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                        <h5>{{ __('keywords.all_revenues') . ' : ' . $totalPrice . ' ' . __('keywords.currency') }}</h5>
                        {{ $payments->render('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div>

    <script>
        function printReceipt(paymentId) {
            // Construct the URL using the payment ID
            var url = `{{ route('admin.payment.print', '') }}/${paymentId}`;

            // Create a new XMLHttpRequest
            var xhr = new XMLHttpRequest();
            xhr.open('POST', url, true); // Change to POST

            // Get the CSRF token from the meta tag
            var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Set the content type and CSRF token header
            xhr.setRequestHeader('Content-Type', 'application/json');
            xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken); // Include CSRF token in headers

            // Send the request without any additional data
            xhr.send(JSON.stringify({})); // Send an empty object if no additional data is required

            xhr.onload = function() {
                if (xhr.status === 200) {
                    console.log('Receipt sent to the printer successfully.'); // Log success
                } else {
                    console.error('Failed to print receipt:', xhr.responseText); // Log error
                }
            };

            xhr.onerror = function() {
                console.error('Request failed:', xhr.statusText); // Log network errors
            };
        }
    </script>
@endsection
