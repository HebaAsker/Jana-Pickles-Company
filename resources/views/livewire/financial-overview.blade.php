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
                        <h5 class="card-title">{{ number_format(abs($balance), 2) }}</h5>
                        @if ($balance < 0)
                            <p class="text-danger">
                             تم سحب مقدار {{ number_format(abs($balance), 2) }} من الرصيد العام
                            </p>
                        @endif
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
