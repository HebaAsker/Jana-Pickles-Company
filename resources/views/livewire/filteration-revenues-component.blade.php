<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">
            <form class="mb-3" id="filter-form">
                <div class="input-group">
                    <select wire:model.live='month' name="month" class="form-control" id="month-filter">
                        <option value="">اختر الشهر</option>
                        @foreach ($arabic_months as $m => $month_name)
                        <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                            {{ $month_name }}
                        </option>
                        @endforeach
                    </select>

                    <select wire:model.live='year' name="year" class="form-control" id="year-filter">
                        <option value="">اختر السنة</option>
                        @for ($y = now()->year; $y >= now()->subYears(5)->year; $y--)
                        <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                        @endfor
                    </select>
                </div>
            </form>


            <div class="card shadow mb-4">
                <div class="card-body">
                    <h5 class="card-title">{{ __('keywords.revenues.index') }}</h5>
                    <table class="table table-hover" id="expensesTable">
                        <thead>
                            <tr>
                                <th class="text-center text-dark" width="5%">ID</th>
                                <th class="text-center text-dark">{{ __('keywords.expense.category') }}</th>
                                <th class="text-center text-dark">{{ __('keywords.expense.price') }}</th>
                                <th class="text-center text-dark">{{ __('keywords.expense.bills_date') }}</th>
                                <th class="text-center text-dark">{{ __('keywords.expense.note') }}</th>
                                <th class="text-center text-dark" width="15%">{{ __('keywords.expense.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody id="expenses-tbody">
                            @if ($data != null)
                            @foreach ($data as $revenue)
                            <tr>
                                <td class="text-center">{{ $revenue->id }}</td>
                                <td class="text-center">{{ $revenue->category->name }}</td>
                                <td class="text-center">{{ number_format($revenue->price, 2) }}</td>
                                <td class="text-center">{{ $revenue->created_at->locale('ar')->translatedFormat('j F Y') }}</td>
                                <td class="text-center">{{ $revenue->note }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center">
                                        <a href="{{ secure_url(route('admin.revenues.edit', ['revenue' => $revenue])) }}" class="btn btn-success mr-2">
                                            <i class="fe fe-edit-2"></i>
                                        </a>
                                        <form class="d-inline" action="{{ secure_url(route('admin.revenues.destroy', ['revenue' => $revenue])) }}" method="post">
                                            @csrf
                                            @method('delete')
                                            <button class="btn btn-danger" type="button" onclick="if(confirm('Are you sure you want to delete this revenue?')) { this.closest('form').submit(); }">
                                                <i class="fe fe-trash"></i>
                                            </button>
                                        </form>
                                        <a href="{{ secure_url(route('admin.revenues.show', ['revenue' => $revenue])) }}" class="btn btn-primary ml-2">
                                            <i class="fe fe-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td class="text-center alert alert-danger" colspan="6">
                                    {{ __('keywords.expense.no_expenses_found') }}
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                    <h5> {{ __('keywords.revenue.all_revenues_price')." : " .$total_prices . " " .__('keywords.currency') }}</h5>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        @if ($data !=null)
                            <div>
                                {{ $data->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
