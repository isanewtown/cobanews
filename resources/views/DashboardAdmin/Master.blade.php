<!DOCTYPE html>
<html lang="en">
@include('DashboardAdmin.header')
<body class="sb-nav-fixed">
    @include('DashboardAdmin.Top')
    
    <div id="layoutSidenav">
        @include('DashboardAdmin.side')
        
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    @yield('content')
                </div>
            </main>
            
            <!-- Footer -->
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &amp;copy; Your Website 2023</div>
                        <div>
                            <a href="#">Privacy Policy</a>
                            &amp;middot;
                            <a href="#">Terms &amp;amp; Conditions</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    
    @stack('scripts')
</body>
</html>
