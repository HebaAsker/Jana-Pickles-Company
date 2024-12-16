    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="card shadow">
                    <div class="card-body">
                        <h5 class="card-title">{{__('keywords.invoice.control_sale_invoices') }}</h5>
                        <div class="card shadow">
                            <div class="card-body">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>{{ __('keywords.invoice_number') }}</th>
                                            <th>{{ __('keywords.client_name') }}</th>
                                            <th>{{ __('keywords.total') }}</th>
                                            <th>{{ __('keywords.actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($invoices as $invoice)
                                            <tr>
                                                <td>{{ $invoice->id }}</td>
                                                <td>{{ $invoice->client->name }}</td>
                                                <td>{{ $invoice->total_amount }}</td>
                                                <td>
                                                    <button class="btn btn-danger"
                                                        wire:click="removeInvoice({{ $invoice->id }})">{{ __('keywords.delete_invoice') }}</button>
                                                    <button class="btn btn-info"
                                                        wire:click="toggleProducts({{ $invoice->id }})">
                                                        {{ $showProductsForInvoiceId === $invoice->id ?  __('keywords.hide_products') : __('keywords.show_products') }}
                                                    </button>
                                                </td>
                                            </tr>

                                            @if ($showProductsForInvoiceId === $invoice->id)
                                                <tr>
                                                    <td colspan="4">
                                                        <h5>{{ __('keywords.associated_products') }}
                                                            {{ $invoice->id }}:</h5>
                                                        <table class="table">
                                                            <thead>
                                                                <tr>
                                                                    <th>{{ __('keywords.product_name') }}</th>
                                                                    <th>{{ __('keywords.quantity') }}</th>
                                                                    <th>{{ __('keywords.price') }}</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($invoice->products as $invoice_product)
                                                                    <tr>
                                                                        <td>{{ $invoice_product->product->name }}</td>
                                                                        <td>{{ $invoice_product->quantity }}</td>
                                                                        <td>{{ $invoice_product->price }}</td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div> <!-- .col-12 -->
            </div> <!-- .row -->
        </div>
    </div>
