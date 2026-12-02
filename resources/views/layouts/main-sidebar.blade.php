<!-- main-sidebar -->
<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<aside class="app-sidebar sidebar-scroll">
    <div class="main-sidebar-header active">
        <a class="desktop-logo logo-light active" href="{{ route('dashboard') }}"><img
                src="{{ URL::asset('assets/img/brand/logo-solla.png') }}" class="main-logo" alt="logo"></a>
        <a class="logo-icon mobile-logo icon-light active" href="{{ route('dashboard') }}"><img
                src="{{ URL::asset('assets/img/brand/favicon-solla.png') }}" class="logo-icon" alt="logo"></a>
    </div>
    <div class="main-sidemenu">
        <ul class="side-menu">

            {{-- dashboard --}}
            <li class="slide pt-1">
                <a class="side-menu__item" href="{{ route('dashboard') }}"><svg xmlns="http://www.w3.org/2000/svg"
                        class="side-menu__icon" viewBox="0 0 24 24">
                        <path d="M0 0h24v24H0V0z" fill="none" />
                        <path d="M5 5h4v6H5zm10 8h4v6h-4zM5 17h4v2H5zM15 5h4v2h-4z" opacity=".3" />
                        <path
                            d="M3 13h8V3H3v10zm2-8h4v6H5V5zm8 16h8V11h-8v10zm2-8h4v6h-4v-6zM13 3v6h8V3h-8zm6 4h-4V5h4v2zM3 21h8v-6H3v6zm2-4h4v2H5v-2z" />
                    </svg><span class="side-menu__label">Dashboard</span></a>
            </li>
            <li class="side-item side-item-category">General</li>

            {{-- pages --}}
            <li class="slide">
                <a class="side-menu__item" data-toggle="slide" href="#">
                    <i style="height: unset; color:#5b6e88" class="fas fa-user-friends side-menu__icon"></i>
                    <span class="side-menu__label">Our Clients</span><i class="angle fe fe-chevron-down"></i></a>
                <ul class="slide-menu">
                    <li><a class="slide-item" href="{{ route('tenants.index') }}">Clients List</a></li>
                    <li><a class="slide-item" href="{{ route('tenants.create') }}">Add Client</a></li>
                </ul>
            </li>

            {{-- plans --}}
            <li class="slide">
                <a class="side-menu__item" data-toggle="slide" href="#">
                    <i style="height: unset; color:#5b6e88" class="fas fa-wallet side-menu__icon"></i>
                    <span class="side-menu__label">Plans</span><i class="angle fe fe-chevron-down"></i></a>
                <ul class="slide-menu">
                    <li><a class="slide-item" href="{{ route('plans.index') }}">Plans List</a></li>
                    <li><a class="slide-item" href="{{ route('plans.create') }}">Add Plan</a></li>
                </ul>
            </li>

            <li class="slide mt-4 mt-4">
            </li>

        </ul>
    </div>
</aside>
<!-- main-sidebar -->
