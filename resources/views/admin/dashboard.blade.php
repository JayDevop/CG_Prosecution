<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg"
    data-sidebar-image="none" data-preloader="disable">


<head>

    <meta charset="utf-8" />
    <title>Dashboard | Chhattisgarh Good Governance and Convergence (GGC)</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('admin-assets/images/favicon.ico')}}">

    <!-- jsvectormap css -->
    <link href="{{ asset('admin-assets/libs/jsvectormap/css/jsvectormap.min.css')}}" rel="stylesheet" type="text/css" />

    <!--Swiper slider css-->
    <link href="{{ asset('admin-assets/libs/swiper/swiper-bundle.min.css')}}" rel="stylesheet" type="text/css" />

    <!-- Layout config Js -->
    <script src="{{ asset('admin-assets/js/layout.js')}}"></script>
    <!-- Bootstrap Css -->
    <link href="{{ asset('admin-assets/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ asset('admin-assets/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ asset('admin-assets/css/app.min.css')}}" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="{{ asset('admin-assets/css/custom.min.css')}}" rel="stylesheet" type="text/css" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Anek+Devanagari:wght@100..800&family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap"
        rel="stylesheet">
    <style>
        .h2_head {
            margin-top: 20px;
            font-weight: 700;
            font-size: 20px;
            color: #12285f;
        }

        .card-animate.card1 {
            background: linear-gradient(180deg, #3C72FC 0%, #C700B1 100%);
            /* background: linear-gradient(180deg, #34446c 0%, #0e3083 100%); */
            /* background: linear-gradient(180deg, #8903F7 0%, #FF7C54 100%); */
            /* background: linear-gradient(180deg, #4b71d4 0%, #7a209d 100%); */

            /* box-shadow: rgba(6, 24, 44, 0.4) 0px 0px 0px 2px, rgba(6, 24, 44, 0.65) 0px 4px 6px -1px, rgba(255, 255, 255, 0.08) 0px 1px 0px inset; */
            color: #fff;
            border-radius: 20px;
        }

        .card-animate.card2 {
            background: linear-gradient(180deg, #8903F7 0%, #FF7C54 100%);
            /* background: linear-gradient(180deg, #34446c 0%, #0e3083 100%); */
            /* background: linear-gradient(180deg, #8903F7 0%, #FF7C54 100%); */
            /* background: linear-gradient(180deg, #3C72FC 0%, #C700B1 100%); */
            /* box-shadow: rgba(6, 24, 44, 0.4) 0px 0px 0px 2px, rgba(6, 24, 44, 0.65) 0px 4px 6px -1px, rgba(255, 255, 255, 0.08) 0px 1px 0px inset; */
            color: #fff;
            border-radius: 20px;
        }

        .bg-soft-success {
            background-color: rgb(0 0 0 / 18%) !important;
        }

        .avatar-sm {
            height: 2rem;
            width: 2rem;

        }

        .card1 a,
        h4,
        i {
            color: #fff;
        }

        .card2 a,
        h4,
        i {
            color: #fff;
        }

        .card1 span {
            color: #fff;
        }

        .card2 span {
            color: #fff;
        }

        body {
            background: url('../admin-assets/images/why-choose-us-bg.jpg')
        }

        .footer {
            left: 0px;
        }

        .main-content {
            margin-left: 0px;
        }

        #page-topbar {
            margin-left: 0px;
        }

        @media (min-width: 768px) {
            #page-topbar {
                left: 0px;
            }
        }
    </style>
</head>

<body>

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
                                    <img src="{{ asset('admin-assets/images/logo.png')}}" alt="" height="50">
                                </span>
                                <span class="logo-lg">
                                    <img src="{{ asset('admin-assets/images/logo.png')}}" alt="" height="100">
                                </span>
                            </a>

                            <a href="#" class="logo logo-light">
                                <span class="logo-sm">
                                    <img src="{{ asset('admin-assets/images/logo.png')}}" alt="" height="50">
                                </span>
                                <span class="logo-lg">
                                    <img src="{{ asset('admin-assets/images/logo.png')}}" alt="" height="100">
                                </span>
                            </a>
                        </div>

                        <a href="#" class="logo logo-light">
                            <span class="logo-sm">
                                <img src="{{ asset('admin-assets/images/logo.png')}}" alt="" height="50">
                            </span>
                            <span class="logo-lg">
                                <img src="{{ asset('admin-assets/images/logo.png')}}" alt="" height="60">
                            </span>
                        </a>
                        <h2 class="h2_head"> Chhattisgarh Good Governance and Convergence (GGC)</h2>
                    </div>

                    <div class="d-flex align-items-center">

                        <div class="dropdown ms-sm-3 header-item topbar-user">

                            <button type="button" class="btn" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="d-flex align-items-center">
                                    <img class="rounded-circle header-profile-user"
                                        src="{{ asset('admin-assets/images/users/avatar-1.jpg')}}" alt="Header Avatar">

                                <span class="d-flex align-items-center">
                                    <span class="text-start ms-xl-2">
                                        {{-- <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">CIP0001</span> --}}
                                        <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">{{ session('user_code') }}</span>
                                        {{-- <span class="d-none d-xl-block ms-1 fs-12 text-muted user-name-sub-text">Admin@gmail.com</span> --}}
                                        @if(!in_array(session('user_level_id'), [1, 2, 3]))
                                            <span class="d-none d-xl-block ms-1 fs-12 user-name-sub-text">Designation - {{ session('user_designation') }} / {{ ucfirst(strtoupper(session('user_role_name'))) }}</span>
                                        @endif
                                    </span>

                                    <span class="text-start ms-xl-2">
                                        {{-- <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">{{ session('user_code') }}</span> --}}
                                        <span class="d-none d-xl-block ms-1 fs-12 user-name-sub-text">Level - {{ ucfirst(strtolower(session('user_level_name'))) }}</span>
                                        <span class="d-none d-xl-block ms-1 fs-12 user-name-sub-text">
                                            {{-- District/Dept/Circle: --}}
                                            {{-- {{ session('district_name_en') ?? session('department_name_hi') ?? session('circle_name_hi') }} --}}
                                            @if (!empty(session('district_name_en')))
                                                District - {{ session('district_name_en') }}
                                            @endif
                                            @if (!empty(session('department_name_hi')))
                                                Dept. - {{ session('department_name_hi') }}
                                            @endif
                                            @if (!empty(session('circle_name_hi')))
                                                Circle - {{ session('circle_name_hi') }}
                                            @endif
                                        </span>
                                    </span>
                                </span>
                            </button>


                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="change-password"><i
                                        class="mdi mdi-onepassword text-muted fs-16 align-middle me-1"></i> <span
                                        class="align-middle" data-key="t-logout">Change Password</span></a>
                                <a class="dropdown-item" href="logout"><i
                                        class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span
                                        class="align-middle" data-key="t-logout">Logout</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- ========== App Menu ========== -->
        <div class="app-menu navbar-menu" style="display: none;">
            <!-- LOGO -->
            <div class="navbar-brand-box">
                <!-- Dark Logo-->
                <a href="#" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="{{ asset('admin-assets/images/logo.png')}}" alt="" height="50">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ asset('admin-assets/images/logo.png')}}" alt="" height="100">
                    </span>
                </a>
                <!-- Light Logo-->
                <a href="#" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="{{ asset('admin-assets/images/logo.png')}}" alt="" height="50">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ asset('admin-assets/images/logo.png')}}" alt="" height="100">
                    </span>
                </a>
                <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
                    id="vertical-hover">
                    <i class="ri-record-circle-line"></i>
                </button>
            </div>

            <div id="scrollbar">
                <div class="container-fluid">

                    <div id="two-column-menu">
                    </div>
                    <ul class="navbar-nav" id="navbar-nav">
                        <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                        {{-- <li class="nav-item">
                            <a class="nav-link menu-link" href="dashboard">
                                <i class="ri-file-list-3-line"></i> <span data-key="t-widgets">Dashboard</span>
                            </a>
                        </li> --}}
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="innovation-form">
                                <i class="ri-file-list-3-line"></i> <span data-key="t-widgets">Innovation Form </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="innovation-report">
                                <i class="ri-layout-grid-line"></i> <span data-key="t-widgets">Innovation Reports</span>
                            </a>
                        </li>
                    </ul>
                </div>
                <!-- Sidebar -->
            </div>

            <div class="sidebar-background"></div>
        </div>
        <!-- Left Sidebar End -->
        <!-- Vertical Overlay-->
        <div class="vertical-overlay"></div>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col">

                            <div class="h-100">
                                <div class="row mb-3 pb-1">
                                    <div class="col-12">
                                        <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                                            <div class="flex-grow-1">
                                                <h4 class="fs-16 mb-1">Welcome to Good Governance and Convergence, Chhattisgarh Portal !</h4>
                                                <p class="text-muted mb-0"></p>
                                            </div>
                                        </div><!-- end card header -->
                                    </div>
                                    <!--end col-->
                                </div>
                                <!--end row-->

                                <div class="row">
                                    <div class="col-xl-3 col-md-6">
                                        <!-- card -->
                                         <a href="{{ route('admin.dashboardState') }}">
                                        <div class="card card-animate card1">

                                            <div class="card-body">

                                                <div class="d-flex align-items-center">
                                                    <div class="flex-grow-1 overflow-hidden">
                                                        <p class="text-uppercase fw-medium text-truncate mb-0">
                                                            Innovation Portal</p>
                                                    </div>
                                                </div>
                                                <!-- <div class="d-flex align-items-end justify-content-between mt-4"> -->
                                                <div class="mt-4">
                                                    <div>
                                                        <!-- <h4 class="fs-22 fw-semibold ff-secondary mb-2"><span
                                                                class="counter-value" data-target="0">0</span> </h4> -->
                                                        <a href="{{ route('admin.manageInnovationDashboard') }}" class="text-decoration-underline">View</a>
                                                    </div>
                                                    <!-- <div class="avatar-sm flex-shrink-0">
                                                        <span class="avatar-title bg-soft-success rounded fs-3">
                                                            <i class="bx bx-globe text-white"></i>
                                                        </span>
                                                    </div> -->
                                                </div>

                                            </div>

                                        </div><!-- end card -->
                                        </a>
                                    </div><!-- end col -->

                                    <div class="col-xl-3 col-md-6">
                                        <!-- card -->
                                        <div class="card card-animate card2">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-grow-1 overflow-hidden">
                                                        <p class="text-uppercase fw-medium text-truncate mb-0">100 Days Challenge Portal</p>
                                                    </div>
                                                </div>
                                                <div class="mt-4">
                                                    <div>

                                                        <a href="{{ route('hundred.dashboardHundredDays') }}" class="text-decoration-underline">View</a>
                                                    </div>

                                                </div>
                                            </div><!-- end card body -->
                                        </div><!-- end card -->
                                        </a>
                                    </div><!-- end col -->

                                    <div class="col-xl-3 col-md-6">
                                        <!-- card -->
                                        <div class="card card-animate card1">
                                            <div class="card-body">
                                            <a href="{{ route('serv.dashboardDeptService') }}">
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-grow-1 overflow-hidden">
                                                        <p class="text-uppercase fw-medium text-truncate mb-0">Department Service Portal</p>
                                                    </div>

                                                </div>
                                                <div class="mt-4">
                                                    <div>

                                                        <a href="{{ route('serv.dashboardDeptService') }}" class="text-decoration-underline">View</a>
                                                    </div>

                                                </div>
                                                </a>
                                            </div><!-- end card body -->

                                        </div><!-- end card -->

                                    </div><!-- end col -->

                                </div> <!-- end row-->


                            </div> <!-- end .h-100-->

                        </div> <!-- end col -->

                        {{-- <div>
                            <div class="row">
                                <div class="col-xl-4">
                                    <div class="card card-height-100">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Chart View</h4>
                                            <div class="flex-shrink-0">
                                                <div class="dropdown card-header-dropdown">
                                                    <a class="text-reset dropdown-btn" href="#"
                                                        data-bs-toggle="dropdown" aria-haspopup="true"
                                                        aria-expanded="false">
                                                        <span class="text-muted">Report<i
                                                                class="mdi mdi-chevron-down ms-1"></i></span>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-end">
                                                        <a class="dropdown-item" href="#">Download Report</a>
                                                        <a class="dropdown-item" href="#">Export</a>
                                                        <a class="dropdown-item" href="#">Import</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card-body">
                                            <div id="store-visits-source"
                                                data-colors='["--vz-primary", "--vz-success", "--vz-warning", "--vz-danger", "--vz-info"]'
                                                class="apex-charts" dir="ltr"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-8">
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Table</h4>
                                            <div class="flex-shrink-0">
                                                <button type="button" class="btn btn-soft-info btn-sm">
                                                    <i class="ri-file-list-3-line align-middle"></i> Generate Report
                                                </button>
                                            </div>
                                        </div>

                                        <div class="card-body">
                                            <div class="table-responsive table-card">
                                                <table
                                                    class="table table-borderless table-centered align-middle table-nowrap mb-0">
                                                    <thead class="text-muted table-light">
                                                        <tr>
                                                            <th scope="col">S.NO.</th>
                                                            <th scope="col">Innovation Id</th>
                                                            <th scope="col">Innovation Title</th>
                                                            <th scope="col">District</th>
                                                            <th scope="col">Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>
                                                                <a href="" class="fw-medium link-primary">#CIP001</a>
                                                            </td>
                                                            <td>Innovation Title</td>
                                                            <td>Raipur</td>
                                                            <td><span class="badge badge-soft-success">Active</span>
                                                            </td>
                                                        </tr><!-- end tr -->
                                                        <tr>
                                                            <td>1</td>
                                                            <td>
                                                                <a href="" class="fw-medium link-primary">#CIP001</a>
                                                            </td>
                                                            <td>Innovation Title</td>
                                                            <td>Raipur</td>
                                                            <td><span class="badge badge-soft-success">Active</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>
                                                                <a href="" class="fw-medium link-primary">#CIP001</a>
                                                            </td>
                                                            <td>Innovation Title</td>
                                                            <td>Raipur</td>
                                                            <td><span class="badge badge-soft-success">Active</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>
                                                                <a href="" class="fw-medium link-primary">#CIP001</a>
                                                            </td>
                                                            <td>Innovation Title</td>
                                                            <td>Raipur</td>
                                                            <td><span class="badge badge-soft-success">Active</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>
                                                                <a href="" class="fw-medium link-primary">#CIP001</a>
                                                            </td>
                                                            <td>Innovation Title</td>
                                                            <td>Raipur</td>
                                                            <td><span class="badge badge-soft-success">Active</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>
                                                                <a href="" class="fw-medium link-primary">#CIP001</a>
                                                            </td>
                                                            <td>Innovation Title</td>
                                                            <td>Raipur</td>
                                                            <td><span class="badge badge-soft-success">Active</span>
                                                            </td>
                                                        </tr>

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                    </div>

                </div>

            </div>


            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <script>
                                document.write(new Date().getFullYear())
                            </script> © Department of Good Governance and Convergence.
                        </div>
                        <div class="col-sm-6">
                            <div class="text-sm-end d-none d-sm-block">
                                Design & Develop by <a target="_blank"
                                    title="CHiPS, External Link that opens in a new window"
                                    href="https://chips.gov.in/">
                                    <strong>CHiPS</strong></a>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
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
    <script src="{{ asset('admin-assets/libs/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{ asset('admin-assets/libs/simplebar/simplebar.min.js')}}"></script>
    <script src="{{ asset('admin-assets/libs/node-waves/waves.min.js')}}"></script>
    <script src="{{ asset('admin-assets/libs/feather-icons/feather.min.js')}}"></script>
    <script src="{{ asset('admin-assets/js/pages/plugins/lord-icon-2.1.0.js')}}"></script>
    <script src="{{ asset('admin-assets/js/plugins.js')}}"></script>

    <!-- apexcharts -->
    <script src="{{ asset('admin-assets/libs/apexcharts/apexcharts.min.js')}}"></script>

    <!-- Vector map-->
    <script src="{{ asset('admin-assets/libs/jsvectormap/js/jsvectormap.min.js')}}"></script>
    <script src="{{ asset('admin-assets/libs/jsvectormap/maps/world-merc.js')}}"></script>

    <!--Swiper slider js-->
    <script src="{{ asset('admin-assets/libs/swiper/swiper-bundle.min.js')}}"></script>

    <!-- Dashboard init -->
    <script src="{{ asset('admin-assets/js/pages/dashboard-ecommerce.init.js')}}"></script>

    <!-- App js -->
    {{-- <script src="{{ asset('admin-assets/js/app.js')}}"></script> --}}
</body>

</html>
