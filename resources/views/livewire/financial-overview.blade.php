<div>
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-4 offset-md-4">
                <!-- Date Picker with Bootstrap styling -->
                <div class="form-group">
                    <label for="date" class="form-label">{{ __('keywords.payment.date') }}</label>
                    <input type="date" wire:model.live="selectedDate" id="date" class="form-control">
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Combined Table with Bootstrap styling -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th class="text-center">{{ __('keywords.client.name') }}/{{ __('keywords.expense.bill_id') }}
                        </th>
                        <th class="text-center">{{ __('keywords.services.category') }}</th>
                        <th class="text-center">
                            {{ __('keywords.services.name') }}/{{ __('keywords.expense.bill_name') }}</th>
                        <th class="text-center">{{ __('keywords.services.price') }}</th>
                        <th class="text-center">{{ __('keywords.payment.date') }}</th>
                        <th class="text-center">{{ __('keywords.details') }}</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Displaying Revenues -->
                    @if (count($revenues) > 0)
                        <tr>
                            <td colspan="6" class="alert alert-warning text-center">{{ __('keywords.sidebar.revenues') }}</td>
                        </tr>

                        @foreach ($revenues as $revenue)
                            <tr>
                                <td class="text-center">{{ $revenue->client->name }}</td>
                                <td class="text-center">{{ $revenue->category->name }}</td>
                                <td class="text-center">{{ $revenue->service->name }}</td>
                                <td class="text-center">{{ number_format($revenue->price, 2) }}</td>
                                <td class="text-center">{{ $revenue->created_at->format('Y-m-d') }}</td>
                                <td class="text-center">{{ __('keywords.sidebar.revenues') }}</td>
                            </tr>
                        @endforeach
                    @endif

                    <!-- Displaying Expenses -->
                    @if (count($expenses) > 0)
                        <td colspan="6" class="alert alert-warning text-center" >{{ __('keywords.expense.index') }}</td>

                        @foreach ($expenses as $expense)
                            <tr>
                                <td class="text-center">{{ $expense->id }}</td>
                                <td class="text-center">{{ $expense->category->name }}</td>
                                <td class="text-center">{{ $expense->service->bill_name }}</td>
                                <td class="text-center">{{ number_format($expense->price, 2) }}</td>
                                <td class="text-center">{{ $expense->created_at->format('Y-m-d') }}</td>
                                <td class="text-center">{{ __('keywords.sidebar.expenses') }}</td>
                            </tr>
                        @endforeach
                    @endif

                    <!-- Displaying Purchase Invoices -->
                    @if (count($purchaseInvoices) > 0)
                        <tr>
                            <td colspan="6" class="alert alert-warning text-center">{{ __('keywords.invoice.allpurchaseinvoices') }}</td>
                        </tr>
                        @foreach ($purchaseInvoices as $purchase)
                            <tr>
                                <td class="text-center">{{ $purchase->id }}</td>
                                <td class="text-center">{{ __('keywords.invoice.buy') }}</td>
                                <td class="text-center">{{ __('keywords.invoice.buy') }}</td>
                                <td class="text-center">{{ number_format($purchase->total_amount, 2) }}</td>
                                <td class="text-center">{{ $purchase->created_at->format('Y-m-d') }}</td>
                                <td class="text-center">{{ __('keywords.invoice.buy') }}</td>
                            </tr>
                        @endforeach
                    @endif

                    <!-- Displaying Sell Invoices -->

                    @if (count($sellInvoices) > 0)
                        <td colspan="6" class="alert alert-warning text-center">{{ __('keywords.invoice.allsellinvoices') }}</td>

                        @foreach ($sellInvoices as $sell)
                            <tr>
                                <td class="text-center">{{ $sell->id }}</td>
                                <td class="text-center">{{ __('keywords.invoice.sell') }}</td>
                                <td class="text-center">{{ __('keywords.invoice.sell') }}</td>
                                <td class="text-center">{{ number_format($sell->total_amount, 2) }}</td>
                                <td class="text-center">{{ $sell->created_at->format('Y-m-d') }}</td>
                                <td class="text-center">{{ __('keywords.invoice.sell') }}</td>
                            </tr>
                        @endforeach
                    @endif

                    <!-- Displaying salaries -->

                    @if (count($salaries) > 0)
                        <td colspan="6" class="alert alert-warning text-center">{{ __('keywords.salary.index') }}</td>

                        @foreach ($salaries as $salary)
                            <tr>
                                <td class="text-center">{{ $salary->employee->name }}</td>
                                <td class="text-center">{{ 'مرتبات' }}</td>
                                <td class="text-center">{{ 'مرتبات' }}</td>
                                <td class="text-center">{{ number_format($salary->amount, 2) }}</td>
                                <td class="text-center">{{ $salary->month->format('Y-m') }}</td>
                                <td class="text-center">{{ 'مرتبات' }}</td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <div class="container mt-4">
        <!-- Summary Section with Bootstrap Cards -->
        <div class="row">
            <div class="col-md-6">
                <div class="card border-success mb-3">
                    <div class="card-header bg-success text-white">{{ __('keywords.sidebar.revenues') }}</div>
                    <div class="card-body">
                        <h5 class="card-title">{{ number_format($totalRevenue, 2) }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-danger mb-3">
                    <div class="card-header bg-danger text-white">{{ __('keywords.sidebar.expenses') }}</div>
                    <div class="card-body">
                        <h5 class="card-title">{{ number_format($totalExpenses, 2) }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-info mb-3">
                    <div class="card-header bg-info text-white">{{ __('keywords.payment.balance') }}</div>
                    <div class="card-body">
                        <h5 class="card-title">{{ number_format($balance, 2) }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-info mb-3">
                    <div class="card-header bg-info text-white">{{ __('keywords.payment.all_balance') }}</div>
                    <div class="card-body">
                        <h5 class="card-title">{{ number_format($all_balance, 2) }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
