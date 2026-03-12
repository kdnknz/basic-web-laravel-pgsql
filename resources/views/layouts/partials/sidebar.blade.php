<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="../../index3.html" class="brand-link">
        <img src="{{ asset('assets/logo/sislogo.png') }}" alt="SISAPP Logo" class="brand-image img" style="opacity: .8">
        <span class="brand-text font-weight-light small">SISAPP</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user (optional) -->
        <div class="user-panel mt-3 mb-3 d-flex">
            <div class="image">
                <a href="{{ route('users.show', $logged_user_id) }}"><i
                        class="fas fa-user-circle fa-2x text-white"></i></a>
            </div>
            <div class="info">
                <a href="{{ route('users.show', $logged_user_id) }}" class="d-block mt-n2">{!! nl2br(wordwrap($logged_name, 50, "\n")) !!}
                    <br><sup> ({{ $logged_role_name }}) </sup>
                </a>
            </div>
        </div>

        <!-- SidebarSearch Form -->
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search" placeholder="Search"
                    aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>
        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">

                @if (array_intersect(['balance_histories'], $menus))
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-credit-card"></i>
                            <p>
                                Reports
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @if (in_array('balance_histories', $menus))
                                <li class="nav-item">
                                    <a href="{{ route('reports.balance_histories') }}" class="nav-link ml-2">
                                        <i class="nav-icon fas fa-link"></i>
                                        <p>Transaction History</p>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif
                @if (array_intersect(['clients'], $menus))
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-database"></i>
                            <p>
                                Masters
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @if (in_array('clients', $menus))
                                <li class="nav-item">
                                    <a href="{{ route('clients.index') }}" class="nav-link ml-2">
                                        <i class="nav-icon fas fa-link"></i>
                                        <p>Clients</p>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif
                @if (array_intersect(['permissions', 'role', 'users', 'categories', 'parameter_globals'], $menus))
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-gear"></i>
                            <p>
                                Configurations
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @if (in_array('permissions', $menus))
                                <li class="nav-item">
                                    <a href="{{ route('permissions.index') }}" class="nav-link ml-2">
                                        <i class="nav-icon fas fa-link"></i>
                                        <p>Permission</p>
                                    </a>
                                </li>
                            @endif
                            @if (in_array('roles', $menus))
                                <li class="nav-item">
                                    <a href="{{ route('roles.index') }}" class="nav-link ml-2">
                                        <i class="nav-icon fas fa-link"></i>
                                        <p>Role</p>
                                    </a>
                                </li>
                            @endif
                            @if (in_array('users', $menus))
                                <li class="nav-item">
                                    <a href="{{ route('users.index') }}" class="nav-link ml-2">
                                        <i class="nav-icon fas fa-link"></i>
                                        <p>User</p>
                                    </a>
                                </li>
                            @endif
                            {{-- @if (in_array('categories', $menus))
                        <li class="nav-item">
                            <a href="{{ route('categories.index') }}" class="nav-link ml-2">
                                <i class="nav-icon fas fa-link"></i>
                                <p>Category</p>
                            </a>
                        </li>
                        @endif --}}
                            @if (in_array('parameter_globals', $menus))
                                <li class="nav-item">
                                    <a href="{{ route('parameter_globals.index') }}" class="nav-link ml-2">
                                        <i class="nav-icon fas fa-link"></i>
                                        <p>Parameter Globals</p>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
<script>
    $(document).ready(function() {
        $('.nav-item > a').on('click', function(e) {
            // Check if the clicked item has a submenu
            if ($(this).next('.nav-treeview').length) {
                e.preventDefault();

                // Collapse sibling submenus
                $(this).parent().siblings().find('.nav-treeview').slideUp().parent().removeClass(
                    'menu-open');

                // Toggle the clicked submenu
                // $(this).next().slideToggle().parent().toggleClass('menu-open');
            }
        });

        // Handle submenu items
        $('.nav-treeview .nav-item > a').on('click', function(e) {
            if ($(this).next('.nav-treeview').length) {
                e.preventDefault();

                // Collapse sibling submenus within the same parent
                $(this).parent().siblings().find('.nav-treeview').slideUp().parent().removeClass(
                    'menu-open');

                // Toggle the clicked submenu
                // $(this).next().slideToggle().parent().toggleClass('menu-open');
            }
        });
    });
</script>
