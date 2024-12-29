<aside class="sidebar-left border-right bg-white shadow" id="leftSidebar" data-simplebar>
    <a href="#" class="btn collapseSidebar toggle-btn d-lg-none text-muted ml-2 mt-3" data-toggle="toggle">
        <i class="fe fe-x"><span class="sr-only"></span></i>
    </a>
    <nav class="vertnav navbar navbar-light">
        <!-- nav bar -->
        <div class="w-100 mb-4 d-flex">
            <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="{{ route('admin.index') }}">
                <img src="{{ asset('assets/pics/logo.png')}}" id="logo" class="navbar-brand-img brand-md">
             </a>
        </div>
        <ul class="navbar-nav flex-fill w-100 mb-2">
            <li class="nav-item w-100" >
                <a class="nav-link" href="{{ route('admin.index') }}">
                    <i class="fe fe-home fe-16"></i>
                    <span class="ml-3 item-text">{{ __('keywords.sidebar.home') }}</span>
                </a>
            </li>
        </ul>

        {{-- Clients --}}
        <h5 class="nav-heading mt-4 mb-1 d-flex align-items-center">
            <span>{{ __('keywords.sidebar.clients') }}</span>
        </h5>
        <ul class="navbar-nav flex-fill w-100 mb-2">
            <li class="nav-item dropdown">
                <a class="dropdown-toggle nav-link" data-toggle="collapse" href="#clients">
                    <i class="fe fe-user fe-16"></i>
                    <span class="ml-3 item-text">{{ __('keywords.client.index') }}</span>
                </a>
                <ul class="collapse list-unstyled pl-4 w-100" id="clients">
                    <li class="nav-item" >
                        <a class="nav-link pl-3" href="{{ route('admin.client.index') }}">
                            <span class="ml-1 item-text">{{ __('keywords.client.all') }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link pl-3" href="{{ route('admin.client.create') }}">
                            <span class="ml-1 item-text">{{ __('keywords.client.add_new_client') }}</span>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>

        {{-- Employees --}}
        <h5 class="nav-heading mt-4 mb-1 d-flex align-items-center">
            <span>{{ __('keywords.sidebar.employees') }}</span>
        </h5>
        <ul class="navbar-nav flex-fill w-100 mb-2">
            <li class="nav-item dropdown">
                <a class="dropdown-toggle nav-link" data-toggle="collapse" href="#employees">
                    <i class="fe fe-user fe-16"></i>
                    <span class="ml-3 item-text">{{ __('keywords.employee.index') }}</span>
                </a>
                <ul class="collapse list-unstyled pl-4 w-100" id="employees">
                    <li class="nav-item">
                        <a class="nav-link pl-3" href="{{ route('admin.employees.index') }}">
                            <span class="ml-1 item-text">{{ __('keywords.employee.all') }}</span>
                        </a>
                    </li>
                    <li class="nav-item" style="border-bottom: 0.5px solid #ddd;">
                        <a class="nav-link pl-3" href="{{ route('admin.employees.create') }}">
                            <span class="ml-1 item-text">{{ __('keywords.employee.add_new_employee') }}</span>
                        </a>
                    </li>
                    <li class="nav-item" >
                        <a class="nav-link pl-3" href="{{ route('admin.salaries.index') }}">
                            <span class="ml-1 item-text">{{ __('keywords.salary.all') }}</span>
                        </a>
                    </li>
                    <li class="nav-item" style="border-bottom: 0.5px solid #ddd;">
                        <a class="nav-link pl-3" href="{{ route('admin.salaries.create') }}">
                            <span class="ml-1 item-text">{{ __('keywords.salary.add_new_salary') }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link pl-3" href="{{ route('admin.absences.index') }}">
                            <span class="ml-1 item-text">{{ __('keywords.absence.all') }}</span>
                        </a>
                    </li>
                    <li class="nav-item" style="border-bottom: 0.5px solid #ddd;">
                        <a class="nav-link pl-3" href="{{ route('admin.absences.create') }}">
                            <span class="ml-1 item-text">{{ __('keywords.absence.add_new_absence') }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link pl-3" href="{{ route('admin.borrows.index') }}">
                            <span class="ml-1 item-text">{{ __('keywords.borrow.all') }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link pl-3" href="{{ route('admin.return_show') }}">
                            <span class="ml-1 item-text">{{ __('keywords.borrow.return_borrow') }}</span>
                        </a>
                    </li>
                    <li class="nav-item" style="border-bottom: 0.5px solid #ddd;">
                        <a class="nav-link pl-3" href="{{ route('admin.borrows.create') }}">
                            <span class="ml-1 item-text">{{ __('keywords.borrow.add_new_borrow') }}</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link pl-3" href="{{ route('admin.vacations.index') }}">
                            <span class="ml-1 item-text">{{ __('keywords.vacation.all') }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link pl-3" href="{{ route('admin.vacations.create') }}">
                            <span class="ml-1 item-text">{{ __('keywords.vacation.add_new_vacation') }}</span>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>


        <h5 class="nav-heading mt-4 mb-1 d-flex align-items-center">
            <span>{{ __('keywords.sidebar.The_treasury') }}</span>
        </h5>
        <ul class="navbar-nav flex-fill w-100 mb-2">

            {{-- Expenses Categories --}}

            <li class="nav-item dropdown">
                {{-- change href value with the id value of the ul to toggle it  --}}
                <a class="dropdown-toggle nav-link" data-toggle="collapse" href="#Ecategory">
                    <i class="fe fe-database fe-16"></i>
                    <span class="ml-3 item-text">{{ __('keywords.sidebar.treasury_categories') }}</span>
                </a>
                <ul class="collapse list-unstyled pl-4 w-100" id="Ecategory">
                    <li class="nav-item">
                        <a class="nav-link pl-3" href="{{ route('admin.expense_categories.index') }}">
                            <span class="ml-1 item-text">{{ __('keywords.category.all') }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link pl-3" href="{{ route('admin.expense_categories.create') }}">
                            <span class="ml-1 item-text">{{ __('keywords.category.add_new_category') }}</span>
                        </a>
                    </li>
                </ul>
            </li>


            {{-- Expenses --}}
            <li class="nav-item dropdown">
                <a class="dropdown-toggle nav-link" data-toggle="collapse" href="#Expenses">
                    <i class="fe fe-codesandbox fe-16"></i>
                    <span class="ml-3 item-text">{{ __('keywords.sidebar.expenses') }}</span>
                </a>
                <ul class="collapse list-unstyled pl-4 w-100" id="Expenses">
                    {{-- Services Table --}}
                    <li class="nav-item">
                        <a class="nav-link pl-3" href="{{ route('admin.expenses.index') }}">
                            <span class="ml-1 item-text">{{ __('keywords.expense.all') }}</span>
                        </a>
                    </li>
                    {{-- Add New Service --}}
                    <li class="nav-item">
                        <a class="nav-link pl-3" href="{{ route('admin.expenses.create') }}">
                            <span class="ml-1 item-text">{{ __('keywords.expense.add_new_expense') }}</span>
                        </a>
                    </li>
                </ul>
            </li>
            {{-- revenues --}}
            <li class="nav-item dropdown">
                <a class="dropdown-toggle nav-link" data-toggle="collapse" href="#Revenues">
                    <i class="fe fe-codesandbox fe-16"></i>
                    <span class="ml-3 item-text">{{ __('keywords.sidebar.revenues') }}</span>
                </a>
                <ul class="collapse list-unstyled pl-4 w-100" id="Revenues">
                    {{-- Services Table --}}
                    <li class="nav-item">
                        <a class="nav-link pl-3" href="{{ route('admin.revenues.index') }}">
                            <span class="ml-1 item-text">{{ __('keywords.revenues.index') }}</span>
                        </a>
                    </li>
                    {{-- Add New Service --}}
                    <li class="nav-item">
                        <a class="nav-link pl-3" href="{{ route('admin.revenues.create') }}">
                            <span class="ml-1 item-text">{{ __('keywords.add_new_revenue') }}</span>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>



        {{-- Products Start --}}
        <h5 class="nav-heading mt-4 mb-1 d-flex align-items-center">
            <span>{{ __('keywords.sidebar.products') }}</span>
        </h5>

        <ul class="navbar-nav flex-fill w-100 mb-2">

            {{-- Product Categories --}}
            <li class="nav-item dropdown">
                <a class="dropdown-toggle nav-link" data-toggle="collapse" href="#Product_Category">
                    <i class="fe fe-box fe-16"></i> <!-- Updated icon to fe-box -->
                    <span class="ml-3 item-text">{{ __('keywords.product_category.index') }}</span>
                </a>
                <ul class="collapse list-unstyled pl-4 w-100" id="Product_Category">
                    {{-- Categories Table --}}
                    <li class="nav-item">
                        <a class="nav-link pl-3" href="{{ route('admin.categories.index') }}">
                            <span class="ml-1 item-text">{{ __('keywords.product_category.all') }}</span>
                        </a>
                    </li>
                    {{-- Add New Category --}}
                    <li class="nav-item">
                        <a class="nav-link pl-3" href="{{ route('admin.categories.create') }}">
                            <span class="ml-1 item-text">{{ __('keywords.product_category.add_new_category') }}</span>
                        </a>
                    </li>
                </ul>
            </li>
            {{-- Product Sub Categories --}}
            <li class="nav-item dropdown">
                <a class="dropdown-toggle nav-link" data-toggle="collapse" href="#SubCategory">
                    <i class="fe fe-box fe-16"></i> <!-- Updated icon to fe-box -->
                    <span class="ml-3 item-text">{{ __('keywords.subcategory.index') }}</span>
                </a>
                <ul class="collapse list-unstyled pl-4 w-100" id="SubCategory">
                    {{-- Subcategories Table --}}
                    <li class="nav-item">
                        <a class="nav-link pl-3" href="{{ route('admin.subcategories.index') }}">
                            <span class="ml-1 item-text">{{ __('keywords.subcategory.all') }}</span>
                        </a>
                    </li>
                    {{-- Add New Subcategory --}}
                    <li class="nav-item">
                        <a class="nav-link pl-3" href="{{ route('admin.subcategories.create') }}">
                            <span class="ml-1 item-text">{{ __('keywords.subcategory.add_new_subcategory') }}</span>
                        </a>
                    </li>
                </ul>
            </li>

            {{-- Products --}}
            <li class="nav-item dropdown">
                <a class="dropdown-toggle nav-link" data-toggle="collapse" href="#Products">
                    <i class="fe fe-box fe-16"></i> <!-- Updated icon to fe-box -->
                    <span class="ml-3 item-text">{{ __('keywords.product.index') }}</span>
                </a>
                <ul class="collapse list-unstyled pl-4 w-100" id="Products">
                    {{-- Products Table --}}
                    <li class="nav-item">
                        <a class="nav-link pl-3" href="{{ route('admin.products.index') }}">
                            <span class="ml-1 item-text">{{ __('keywords.product.all') }}</span>
                        </a>
                    </li>
                    {{-- Add New Product --}}
                    <li class="nav-item">
                        <a class="nav-link pl-3" href="{{ route('admin.products.create') }}">
                            <span class="ml-1 item-text">{{ __('keywords.product.add_new_product') }}</span>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
        {{-- Invoices Start --}}
        <h5 class="nav-heading mt-4 mb-1 d-flex align-items-center">
            <span>{{ __('keywords.sidebar.invoices') }}</span>
        </h5>

        <ul class="navbar-nav flex-fill w-100 mb-2">



            {{-- All sell Invoices --}}

            <li class="nav-item ">
                <a class="nav-link" href="{{ route('admin.invoices.sell.index') }}">
                    <i class="fe fe-box fe-16"></i> <!-- Updated icon to fe-box -->
                    <span class="ml-3 item-text">{{ __('keywords.invoice.allsellinvoices') }}</span>
                </a>
            </li>


            {{-- Sell Product --}}
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.sell-invoice') }}">
                    <i class="fe fe-box fe-16"></i> <!-- Updated icon to fe-box -->
                    <span class="ml-3 item-text">{{ __('keywords.invoice.sell') }}</span>
                </a>
            </li>

        </ul>
        @if (Auth::user()->role == 'admin')
            {{-- Reports Start --}}
            <h5 class="nav-heading mt-4 mb-1 d-flex align-items-center">
                <span>{{ __('keywords.sidebar.reports') }}</span>
            </h5>
            <ul class="navbar-nav flex-fill w-100 mb-2">

                {{-- Daily Reports --}}

                <li class="nav-item">
                    <a class="nav-link" href="{{ secure_url(route('admin.reports.dayreport')) }}">
                        <i class="fe fe-clipboard fe-16"></i>

                        <span class="ml-3 item-text">{{ __('keywords.reports.dayreport') }}</span>
                    </a>
                </li>
            </ul>
        @endif

        <div class="btn-box w-100 mt-4 mb-1">
            <a href="{{ secure_url(route('admin.clinic.settings')) }}" class="btn mb-2 btn-primary btn-lg btn-block">
                <i class="fe fe-settings fe-16 mr-2"></i><span
                    class="small">{{ __('keywords.sidebar.settings') }}</span>
            </a>
        </div>
    </nav>
</aside>
