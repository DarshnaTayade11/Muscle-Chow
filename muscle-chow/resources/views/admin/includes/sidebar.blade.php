<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

    <div class="app-brand demo">
        <a href="#" class="app-brand-link">

            <span class="app-brand-text demo menu-text fw-bolder ms-2">
                <img src="{{ asset('sneatassets/assets/img/logo.png') }}" alt="logo" style="height:100px;width:150px">
            </span>

        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">

        <!-- Dashboard -->
        <li class="menu-item {{ request()->is('admin/banners') ? 'active' : '' }}">
            <a href="{{ url('admin/banners') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div>Home</div>
            </a>
        </li>
        <li class="menu-item {{ request()->is('admin/products*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-dish"></i>
                <div>Meals</div>
            </a>

            <ul class="menu-sub">

                <li class="menu-item {{ request()->is('admin/products') ? 'active' : '' }}">
                    <a href="{{ url('admin/products') }}" class="menu-link">
                        <div>List Products</div>
                    </a>
                </li>

                <li class="menu-item {{ request()->is('admin/products/create') ? 'active' : '' }}">
                    <a href="{{ url('admin/products/create') }}" class="menu-link">
                        <div>Add Product</div>
                    </a>
                </li>

            </ul>
        </li>

        <!-- Add Client -->
        <!-- <li class="menu-item {{ request()->is('add-client') ? 'active' : '' }}">
            <a href="{{ url('/add-client') }}" class="menu-link">
                <i class="bx bx-user me-2"></i>
                <div>Add Client</div>
            </a>
        </li> -->

        <!-- Client List -->
        <!-- <li class="menu-item {{ request()->is('client-list') ? 'active' : '' }}">
            <a href="{{ url('/client-list') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-layout"></i>
                <div>Client List</div>
            </a>
        </li> -->

        <!-- CPANEL -->


    </ul>

</aside>
<!-- / Menu -->


<!-- Layout container -->
<div class="layout-page">

    <!-- Navbar -->
    <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
        id="layout-navbar">

        <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
            <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                <i class="bx bx-menu bx-sm"></i>
            </a>
        </div>

        <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">

            <ul class="navbar-nav flex-row align-items-center ms-auto">

                <!-- Admin Info -->
                <li class="nav-item d-flex align-items-center me-3">
                    <div class="text-end me-2">
                        <div class="fw-bold">Admin</div>
                        <small class="text-muted">
                            {{ Auth::guard('admin')->user()->username ?? 'admin' }}
                        </small>
                    </div>

                    <div class="avatar">
                        <span class="avatar-initial rounded-circle bg-warning text-white">
                            AD
                        </span>
                    </div>
                </li>

                <!-- Logout -->
                <li class="nav-item">
                    <a href="{{ route('admin.logout') }}"
                        class="nav-link px-0">
                        <i class="bx bx-log-out fs-3"></i>
                    </a>
                </li>

            </ul>

        </div>

    </nav>