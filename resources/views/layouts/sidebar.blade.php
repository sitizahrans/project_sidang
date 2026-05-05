<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="../dashboard/index.html" class="b-brand text-primary">
                <!-- ========   Change your logo from here   ============ -->
                <img src="../assets/images/logo-dark.svg" class="img-fluid logo-lg" alt="logo">
            </a>
        </div>
        <div class="navbar-content">
            <ul class="pc-navbar">
                <li class="pc-item">
                    <a href={{route('home.dashboard')}} class="pc-link">
                        <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
                        <span class="pc-mtext">Dashboard</span>
                    </a>
                </li>

                <li class="pc-item pc-caption">
                    <label>UI Components</label>
                    <i class="ti ti-dashboard"></i>
                </li>
                <li class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link"><span class="pc-micon"><i class="ti ti-menu"></i></span><span class="pc-mtext">Menu
                            levels</span><span class="pc-arrow"><i data-feather="chevron-right"></i></span></a>
                    <ul class="pc-submenu">
                        <!-- menu tunggal start -->
                        <li class="pc-item"><a class="pc-link" href={{route('user.index')}}>Admin</a></li>
                        <li class="pc-item"><a class="pc-link" href={{route('customer.index')}}>Customer</a></li>
                        <li class="pc-item"><a class="pc-link" href={{route('teknisi.index')}}>Teknisi</a></li>
                        <li class="pc-item"><a class="pc-link" href={{route('work-order.index')}}>Work Order</a></li>

                        <!-- menu tunggal end -->

                        <!-- menu bercabang start -->

                        <!-- menu bercabang end -->
                        <!-- tambahkan menu di sini 👇 (li) -->

                    </ul>
                </li>
            </ul>

        </div>
    </div>
</nav>
