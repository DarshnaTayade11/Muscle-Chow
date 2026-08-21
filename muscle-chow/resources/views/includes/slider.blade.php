<div class="sidebar sectionspacing ">

        <div class="profile ">
           <div class="avatar">
    <img src="{{ asset('assets/img/user.png') }}" alt="Profile">
</div>
            <h2>Welcome back,<br>Shital</h2>
        </div>

        <div class="menu">

            <a href="{{ route('dashboard') }}"
                class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i> Dashboard
            </a>

            <a href="{{ route('order') }}"
                class="{{ request()->routeIs('order') ? 'active' : '' }}">
                <i class="bi bi-bag"></i> Orders
            </a>

            <a href="{{ route('subscription') }}"
            class="{{ request()->routeIs('subscription') ? 'active' : '' }}">
            <i class="bi bi-grid"></i> Subcriptions
        </a>

             <a href="{{ route('downloads') }}"
            class="{{ request()->routeIs('downloads') ? 'active' : '' }}">
            <i class="bi bi-grid"></i> Downloads
        </a>

            <a href="{{ route('addresses') }}"
                class="{{ request()->routeIs('addresses') ? 'active' : '' }}">
                <i class="bi bi-geo-alt"></i> Addresses
            </a>

            <a href="{{ route('account-details') }}"
                class="{{ request()->routeIs('account-details') ? 'active' : '' }}">
                <i class="bi bi-person"></i> Account Details
            </a>

            <hr>

            <a href=""
                style="color:#e74c3c"
                >
                <i class="bi bi-box-arrow-right"></i> Log Out
            </a>


        </div>

    </div>