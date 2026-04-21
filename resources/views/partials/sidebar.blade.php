<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">

       
        @can('manage user')
            <li class="nav-item">
                <a class="nav-link" href="{{ route('users.index') }}">
                    <span class="menu-title">Users</span>
                    <i class="mdi mdi-account menu-icon"></i>
                </a>
            </li>
        @endcan
       @can('manage order')
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="menu-title">Manage Order</span>
                <i class="mdi mdi-cart menu-icon"></i>
            </a>
        </li>
        @endcan

        @can('manage blogs')
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="menu-title">Manage Blogs</span>
                <i class="mdi mdi-note-text menu-icon"></i>
            </a>
        </li>
        @endcan

        @can('manage reports')
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="menu-title">Manage Reports</span>
                <i class="mdi mdi-file-chart menu-icon"></i>
            </a>
        </li>
        @endcan

        @can('manage settings')
        <li class="nav-item">
            <a class="nav-link" href="#">
                <span class="menu-title">Settings</span>
                <i class="mdi mdi-settings menu-icon"></i>
            </a>
        </li>
        @endcan
                

    </ul>
</nav>