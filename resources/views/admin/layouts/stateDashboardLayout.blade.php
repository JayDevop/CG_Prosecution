<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg"
    data-sidebar-image="none" data-preloader="disable">

<head>
    <meta charset="utf-8" />
    <title>{{ env('DEPARTMENT_NAME_TITLE', 'Department Name')}}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('admin-assets/images/favicon.ico')}}">
    <!-- Layout config Js -->
    <script src="{{ asset('admin-assets/js/layout.js')}}"></script>
    <!-- Bootstrap Css -->
    <link href="{{ asset('admin-assets/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css" />

    <!-- Include Select2 CSS -->
    <link href="{{ asset('admin-assets/js/select2.min.css')}}" rel="stylesheet" type="text/css"></link>
    <!-- Icons Css -->
    <link href="{{ asset('admin-assets/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ asset('admin-assets/css/app.min.css')}}" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="{{ asset('admin-assets/css/custom.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-assets/css/gg-asset.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-assets/css/fontawesome-all.min.css')}}" rel="stylesheet" type="text/css" />


    <style>
        /* css for this page only */

        .card-animate.card1 {
            background: linear-gradient(180deg, #0d286c 0%, #0e3083 100%);
            color: #fff;
            border-radius: 20px;
        }
        .card-animate.card2 {
            background: linear-gradient(180deg, #0d286c 0%, #0e3083 100%);
            color: #fff;
            border-radius: 20px;
        }

        /* .card-animate.card2 {
            background: linear-gradient(180deg, #8903F7 0%, #FF7C54 100%);
            color: #fff;
            border-radius: 20px;
        } */

        /* end of css for this page only */
    </style>
    <style>
        body {
            background: url('../admin-assets/images/why-choose-us-bg.webp')
        }
    </style>
    @yield('styles')
</head>

<body>
    {{-- state login layout --}}
    <!-- Begin page -->
    <div id="layout-wrapper">
        <header id="page-topbar">
            <div class="layout-width">
                <div class="navbar-header">
                    <div class="d-flex">
                        <!-- LOGO -->
                        <div class="navbar-brand-box horizontal-logo">
                            <a href="#" class="logo logo-dark">
                                <span class="logo-sm">
                                    <img src="{{ asset('admin-assets/images/logo-sm.png')}}" alt="" height="22"
                                        height="22">
                                </span>
                                <span class="logo-lg">
                                    <img src="{{ asset('admin-assets/images/logo-dark.png')}}" alt="" height="100">
                                </span>
                            </a>
                            <a href="#" class="logo logo-light">
                                <span class="logo-sm">
                                    <img src="{{ asset('admin-assets/images/logo-sm.png')}}" alt="" height="22">
                                </span>
                                <span class="logo-lg">
                                    <img src="{{ asset('admin-assets/images/logo.png')}}" alt="" height="100">
                                </span>
                            </a>
                        </div>
                        <button type="button"
                            class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger"
                            id="topnav-hamburger-icon">
                            <span class="hamburger-icon">
                                <span></span>
                                <span></span>
                                <span></span>
                            </span>
                        </button>
                        <h2 class="h2_head">{{ env('DEPARTMENT_NAME', 'Department Name')}}</h2>
                    </div>
                    <div class="d-flex align-items-center">

                        <div class="dropdown ms-sm-3 header-item topbar-user">
                            <button type="button" class="btn" id="page-header-user-dropdown " data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="d-flex align-items-center">
                                    <img class="rounded-circle header-profile-user"
                                        src="{{ asset('admin-assets/images/users/avatar-1.jpg')}}" alt="Header Avatar">

                                <span class="d-flex align-items-center">
                                    <span class="text-start ms-xl-2">
                                        {{-- <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">CIP0001</span> --}}
                                        <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">{{ session('user_code') }}</span>
                                        {{-- @if(!in_array(session('user_level_id'), [1, 2, 3])) --}}
                                            <span class="d-none d-xl-block ms-1 fs-10 user-name-sub-text">Role - Admin</span>
                                        {{-- @endif --}}
                                    </span>


                                </span>
                            </span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                @if(in_array(session('user_level_id'), [4, 5, 6]))
                                <a class="dropdown-item" href="{{ route('admin.profileManualUpdate') }}">
                                    <i class="mdi mdi-bag-personal text-muted fs-16 align-middle me-1"></i>
                                    <span class="align-middle">Profile Update</span>
                                @endif
                                <a class="dropdown-item" href="{{ route('auth.passwordChange') }}"><i
                                        class="mdi mdi-onepassword text-muted fs-16 align-middle me-1"></i> <span
                                        class="align-middle" data-key="t-logout">Change Password</span></a>
                                <a class="dropdown-item" href="{{ route('auth.logout') }}"><i
                                        class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span
                                        class="align-middle" data-key="t-logout">Logout</span></a>

                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- removeNotificationModal -->

        <!-- /.modal -->
        <!-- ========== App Menu ========== -->
        @include('admin.layouts.include.stateSideMenu')
        <!-- Left Sidebar End -->
        <!-- Vertical Overlay-->
        <div class="vertical-overlay"></div>
        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        @yield('content')
        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <script>
                            document.write(new Date().getFullYear())
                        </script> © {{ env('DEPARTMENT_NAME', 'Department Name') }}
                    </div>
                    <div class="col-sm-6">
                        <div class="text-sm-end d-none d-sm-block">
                            Design & Develop by <a target="_blank" title="CHiPS, External Link that opens in a new window"
                                href="https://chips.gov.in/">
                                <strong>CHiPS</strong></a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- end main content-->
    </div>
    <!-- END layout-wrapper -->
    <!--start back-to-top-->
    <button onclick="topFunction()" class="btn btn-danger btn-icon" id="back-to-top">
        <i class="ri-arrow-up-line"></i>
    </button>
    <!--end back-to-top-->
    <!--preloader-->
    <div id="preloader">
        <div id="status">
            <div class="spinner-border text-primary avatar-sm" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script src="{{ asset('admin-assets/js/jquery-3.7.1.min.js')}}"></script>
    <script src="{{ asset('admin-assets/libs/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{ asset('admin-assets/libs/simplebar/simplebar.min.js')}}"></script>
    <script src="{{ asset('admin-assets/libs/node-waves/waves.min.js')}}"></script>
    <script src="{{ asset('admin-assets/libs/feather-icons/feather.min.js')}}"></script>
    <script src="{{ asset('admin-assets/js/pages/plugins/lord-icon-2.1.0.js')}}"></script>
    <script src="{{ asset('admin-assets/js/plugins.js')}}"></script>
    <!-- prismjs plugin -->
    <script src="{{ asset('admin-assets/libs/prismjs/prism.js')}}"></script>
    <script src="{{ asset('admin-assets/js/app.js')}}"></script>

    <script src="{{ asset('admin-assets/js/sweetalert2.js')}}"></script>
    <script src="{{ asset('admin-assets/js/select2.min.js')}}"></script>

    {{-- lms - prevent manual date entry --}}
    <script>
        document.querySelectorAll('input[type="date"]').forEach(function(dateInput) {
            dateInput.addEventListener('keydown', function(e) {
                e.preventDefault(); // Block keyboard input
            });
        });
    </script>
    @yield('scripts')


</body>

</html>
