<div>
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<h3>{{ __('keywords.invoice.control_sale_invoices') }}</h3>

<table class="table">
    <thead>
        <tr>
            <th>{{ __('keywords.invoice_number') }}</th>
            <th>{{ __('keywords.client_name') }}</th>
            <th>{{ __('keywords.total') }}</th>
            <th>{{ __('keywords.created_at') }}</th>
            <th>{{ __('keywords.actions') }}</th>
        </tr>
    </thead>
    <tbody>
        @if ($invoices->count() > 0)
            @foreach ($invoices as $invoice)
                <tr>
                    <td>
                        <a href="{{ route('invoice.print', ['id' => $invoice->id]) }}">
                            {{ $invoice->id }}
                        </a>
                    </td>
                    <td>{{ $invoice->client->name }}</td>
                    <td>{{ number_format($invoice->total_amount, 2) }}</td>
                    <td>{{ $invoice->created_at->format('Y-m-d') }}</td>
                    <td>
                        <button wire:click="removeInvoice({{ $invoice->id }})" class="btn btn-danger">
                            {{ __('keywords.delete_invoice') }}
                        </button>
                        <button wire:click="toggleProducts({{ $invoice->id }})" class="btn btn-info">
                            {{ $showProductsForInvoiceId === $invoice->id ? __('keywords.hide_products') : __('keywords.show_products') }}
                        </button>
                    </td>
                </tr>
                @if ($showProductsForInvoiceId === $invoice->id)
                    <tr>
                        <td colspan="5">
                            <strong>{{ __('keywords.associated_products') }} {{ $invoice->id }}:</strong>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>{{ __('keywords.product_name') }}</th>
                                        <th>{{ __('keywords.quantity') }}</th>
                                        <th>{{ __('keywords.price') }}</th>
                                        <th>{{ __('keywords.total') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($invoice->products as $invoice_product)
                                        <tr>
                                            <td>{{ $invoice_product->name }}</td>
                                            <td>{{ $invoice_product->pivot->quantity }}</td>
                                            <td>{{ number_format($invoice_product->pivot->price, 2) }}</td>
                                            <td>{{ number_format($invoice_product->pivot->price * $invoice_product->pivot->quantity, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </td>
                    </tr>
                @endif
            @endforeach
        @endif
    </tbody>
</table>

{{ $invoices->render('pagination::bootstrap-4') }}
</div>
