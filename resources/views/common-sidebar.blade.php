<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
            <div class="sidebar-brand-icon rotate-n-15">
                <i class="fas fa-laugh-wink"></i>
            </div>
            <div class="sidebar-brand-text mx-3">SB Admin <sup>2</sup></div>
        </a>

        <hr class="sidebar-divider my-0">

        <!-- Nav Item - Dashboard -->
        <li class="nav-item active">
            <a class="nav-link" href="index.html">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span></a>
        </li>

        <!-- Divider -->
        <hr class="sidebar-divider">


        <!-- Nav Item - Pages *Category* Menu -->
        <li class="nav-item">
            <a class="nav-link" href="{{ url('/category') }}">
                <i class="fas fa-fw fa-cog"></i>
                <span>Category</span>
            </a>

            <a class="nav-link" href="{{ url('/add_category') }}">
                <span>Add Category</span>
            </a>

            <a class="nav-link" href="{{ url('/category') }}">
                <span>View Category</span>
            </a>
        </li>

        <!-- Nav Item - Pages *post* Menu -->
        <li class="nav-item">
            <a class="nav-link" href="{{ url('/posts') }}">
                <i class="fas fa-fw fa-cog"></i>
                <span>Posts</span>
            </a>

            <a class="nav-link" href="{{ url('/add_post') }}">
                <span>Add Post</span>
            </a>

            <a class="nav-link" href="{{ url('/posts') }}">
                <span>View Post</span>
            </a>
        </li>

        <!-- Nav Item -User Menu -->
                <li class="nav-item">
            <a class="nav-link" href="{{ url('/users') }}">
                <i class="fas fa-fw fa-cog"></i>
                <span>Users</span>
            </a>

        </li>

    </ul>