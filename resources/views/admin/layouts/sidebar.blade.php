<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="{{route('admin.dashboard')}}" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{asset('assets/logo/main.png')}}" alt="" height="10">
            </span>
            <span class="logo-lg">
                <img src="{{asset('assets/logo/main.png')}}" alt="" height="10">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="{{route('admin.dashboard')}}" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{asset('assets/logo/main.png')}}" alt="" height="10">
            </span>
            <span class="logo-lg">
                <img src="{{asset('assets/logo/main.png')}}" alt="" height="10">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                <li class="nav-item">
                    <a @if(!in_array(request()->route()->getName(),['admin.dashboard'])) href="{{ route('admin.dashboard') }}" @endif class="nav-link menu-link @if(in_array(request()->route()->getName(),['admin.dashboard'])) active @endif">
                        <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboards</span>
                    </a>
                    <a @if(!request()->is('admin/user')) href="{{ route('admin.user') }}" @endif class="nav-link menu-link @if(request()->is('admin/user*')) active @endif">
                        <i class="bx bx-user-circle"></i> <span data-key="t-user">Users</span>
                    </a>
                    <a @if(!request()->is('admin/category*')) href="{{ route('admin.category') }}" @endif class="nav-link menu-link @if(request()->is('admin/category*')) active @endif">
                        <i class="bx bx-category"></i> <span data-key="t-category">Category</span>
                    </a>
                    <a @if(!request()->is('admin/product')) href="{{ route('admin.product') }}" @endif class="nav-link menu-link @if(request()->is('admin/product*')) active @endif">
                        <i class="bx bxl-product-hunt"></i> <span data-key="t-product">Product Management</span>
                    </a>
                    <a @if(!request()->is('admin/order')) href="{{ route('admin.order') }}" @endif class="nav-link menu-link @if(request()->is('admin/order*')) active @endif">
                        <i class="ri-box-1-fill"></i> <span data-key="t-product">Order Management</span>
                    </a>
                </li>

            </ul>
        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>
