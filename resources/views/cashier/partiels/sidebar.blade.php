<aside class="sidebar-left border-right bg-white shadow" id="leftSidebar" data-simplebar>
    <a href="#" class="btn collapseSidebar toggle-btn d-lg-none text-muted ml-2 mt-3" data-toggle="toggle">
        <i class="fe fe-x"><span class="sr-only"></span></i>
    </a>
    <nav class="vertnav navbar navbar-light">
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
    </nav>
</aside>
