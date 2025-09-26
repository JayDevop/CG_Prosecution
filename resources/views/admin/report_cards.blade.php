@extends('admin.layouts.stateDashboardLayout')
{{-- @section('title', 'Dashboard') --}}
@section('styles')
    {{--
<link href="{{ asset('admin-assets/css/gg-asset.css')}}" rel="stylesheet" type="text/css" /> --}}
    <link href="{{ asset('admin-assets/css/all.min.css') }}" rel="stylesheet">
    <style>
        /* .pastel-blue {
                background-color: #d0ebff !important;
            }

            .pastel-green {
                background-color: #d3f9d8 !important;
            }

            .pastel-yellow {
                background-color: #fff3bf !important;
            }

            .pastel-pink {
                background-color: #ffd6e0 !important;
            } */

        .same-height-card {
            min-height: 100px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-radius: 0.75rem;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
            transition: transform 0.2s ease-in-out;
        }

        .same-height-card:hover {
            transform: scale(1.02);
        }

        /* Tight rows */
        .row.g-0>[class*='col-'] {
            padding-top: 0 !important;
            padding-bottom: 0 !important;
        }


        .zoom-card:hover {
            transform: scale(1.05);
            box-shadow: 0 0px 0px rgba(0, 0, 0, 0.2);
            transition: all ease-in-out 0.2s;
        }

        .zoom-card {
            transition: all ease-in-out 0.2s;
        }

        .card-header:hover .card-body {
            background: #fff !important;
        }

        .box:before {
            content: "";
            z-index: -1;
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            background: linear-gradient(-45deg, #c6f8ff 0%, #595cff 100%);
            transform: translate3d(0px, 20px, 0) scale(0.95);
            filter: blur(20px);
            opacity: var(0.7);
            transition: opacity 0.3s;
            border-radius: inherit;
        }

        .box::after {
            content: "";
            z-index: -1;
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            background: inherit;
            border-radius: inherit;
        }

        .zoom-icon {
            transition: transform 0.3s ease;
        }

        .zoom-icon:hover {
            transform: scale(1.2);
            /* Zoom in by 20% */
        }

        .card-animate-custom {
            transition: all 0.4s ease;
            /* Smooth transition for all properties */
            cursor: pointer;
            background-color: #ffffff;
            /* Default white background */
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            /* Subtle base shadow */
            border-radius: 10px;
        }

        .card-animate-custom:hover {
            transform: scale(1.02);
            background-color: #f0f9ff;
            /* Light blue hover */
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
            /* Deeper shadow on hover */
        }

        .section-divider {
            border: none;
            border-top: 4px solid #ccc;
            margin: 15px 0;
            width: 100%;
            opacity: 0.6;
        }

        .section-title {
            font-weight: bold;
            font-size: 18px;
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .section-title i {
            margin-right: 8px;
        }

        .card-report {
            border: 2px solid;
            border-radius: 10px;
            padding: 10px 15px;
            margin: 8px 0;
            display: flex;
            align-items: center;
            transition: 0.3s;
        }

        .card-report i {
            font-size: 20px;
            margin-right: 10px;
        }

        .card-blue {
            border-color: #0d6efd;
            color: #0d6efd;
        }

        .card-green {
            border-color: #198754;
            color: #198754;
        }

        .card-orange {
            border-color: #fd7e14;
            color: #fd7e14;
        }

        .card-red {
            border-color: #dc3545;
            color: #dc3545;
        }

        .report-group {
            margin-bottom: 25px;
        }
    </style>
@endsection

@section('content')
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
                                            <h4 class="fs-16 mb-1">Reports</h4>
                                            {{-- <p class="text-muted ">Track the Total Number of Entries Based on
                                            User Role</p> --}}
                                        </div>
                                    </div><!-- end card header -->
                                </div>
                                <!--end col-->
                            </div>
                            <!--end row-->
                        </div> <!-- end .h-100-->
                    </div> <!-- end col -->
                </div>
                <div class="row">
                    <div class="section-title text-primary"><i class="fas fa-lightbulb" style="color: #0d6efd"></i>
                        Innovation Reports</div>
                    <div class="col-xl-3 col-md-6 ">
                        <a href="{{ route('rpt.innovationAllList') }}" class="zoom-card text-decoration-none"
                            target="_blank">
                            <div class="card card-animate pastel-blue same-height-card box">
                                <div class="card-body p-3">
                                    <p class="text-uppercase fw-medium text-dark small mb-1"><i
                                            class="fas fa-lightbulb fa-lg text-primary"></i> &nbsp;Innovations </p>

                                    <h6 class="fs-16 fw-semibold ff-secondary text-dark ">Innovation List</h6>
                                </div>
                            </div>
                        </a>
                    </div>

                    {{-- <div class="col-xl-3 col-md-6 ">
                        <a href="#" class="zoom-card text-decoration-none" target="_blank">
                            <div class="card card-animate pastel-blue same-height-card box">
                                <div class="card-body p-3">
                                    <p class="text-uppercase fw-medium text-dark small mb-1"><i class="fas fa-tree fa-lg text-success"></i> &nbsp; Innovations </p>
                                    <h6 class="fs-16 fw-semibold ff-secondary text-dark ">Circle (Forest) Innovation Reports
                                    </h6>
                                </div>
                            </div>
                        </a>
                    </div> --}}

                    <div class="col-xl-3 col-md-6 ">
                        <a href="{{ route('rpt.districtWiseInnovationCount') }}" class="zoom-card text-decoration-none"
                            target="_blank">
                            <div class="card card-animate pastel-blue same-height-card box">
                                <div class="card-body p-3">
                                    <p class="text-uppercase fw-medium text-dark small mb-1"><i
                                            class="fas fa-map-marked-alt fa-lg text-warning"></i> &nbsp; Innovations </p>
                                    <h6 class="fs-16 fw-semibold ff-secondary text-dark ">District Innovation Reports</h6>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-xl-3 col-md-6 ">
                        <a href="{{ route('rpt.departmentWiseInnovationCount') }}" class="zoom-card text-decoration-none"
                            target="_blank">
                            <div class="card card-animate pastel-blue same-height-card box">
                                <div class="card-body p-3">
                                    <p class="text-uppercase fw-medium text-dark small mb-1"><i
                                            class="fas fa-building fa-lg text-info"></i> &nbsp; Innovations </p>
                                    <h6 class="fs-16 fw-semibold ff-secondary text-dark ">Department Innovation Reports</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-md-6 ">
                        <a href="{{ route('rpt.officerWiseInnovations') }}" class="zoom-card text-decoration-none"
                            target="_blank">
                            <div class="card card-animate pastel-blue same-height-card box">
                                <div class="card-body p-3">
                                    <p class="text-uppercase fw-medium text-dark small mb-1"><i
                                            class="fas fa-users fa-lg text-primary"></i> &nbsp; Innovations </p>
                                    <h6 class="fs-16 fw-semibold ff-secondary text-dark ">Officer Wise Innovation Reports
                                    </h6>
                                </div>
                            </div>
                        </a>
                    </div>

                </div>
                <div class="row">
                    <div class="col-xl-3 col-md-6 ">
                        <a href="{{ route('rpt.innovationAllList', ['innv_by_ias' => 1]) }}"
                            class="zoom-card text-decoration-none" target="_blank">
                            <div class="card card-animate pastel-blue same-height-card box">
                                <div class="card-body p-3">
                                    <p class="text-uppercase fw-medium text-dark small mb-1"><i
                                            class="fas fa-user-tie fa-lg text-secondary"></i> &nbsp; Innovations </p>
                                    <h6 class="fs-16 fw-semibold ff-secondary text-dark ">Innovation List By IAS</h6>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-xl-3 col-md-6 ">
                        <a href="{{ route('rpt.innovationAllList', ['innv_by_ips' => 2]) }}"
                            class="zoom-card text-decoration-none" target="_blank">
                            <div class="card card-animate pastel-blue same-height-card box">
                                <div class="card-body p-3">
                                    <p class="text-uppercase fw-medium text-dark small mb-1"><i
                                            class="fas fa-shield-alt fa-lg text-danger"></i> &nbsp; Innovations </p>
                                    <h6 class="fs-16 fw-semibold ff-secondary text-dark ">Innovation List By IPS</h6>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-xl-3 col-md-6 ">
                        <a href="{{ route('rpt.innovationAllList', ['innv_by_ifs' => 3]) }}"
                            class="zoom-card text-decoration-none" target="_blank">
                            <div class="card card-animate pastel-blue same-height-card box">
                                <div class="card-body p-3">
                                    <p class="text-uppercase fw-medium text-dark small mb-1"><i
                                            class="fas fa-leaf fa-lg text-success"></i> &nbsp; Innovations </p>
                                    <h6 class="fs-16 fw-semibold ff-secondary text-dark ">Innovation List By IFS</h6>
                                </div>
                            </div>
                        </a>
                    </div>


                    <div class="col-xl-3 col-md-6 ">
                        <a href="{{ route('rpt.categorywiseInnovations') }}" class="zoom-card text-decoration-none"
                            target="_blank">
                            <div class="card card-animate pastel-blue same-height-card box">
                                <div class="card-body p-3">
                                    <p class="text-uppercase fw-medium text-dark small mb-1"> <i
                                            class="fas fa-layer-group fa-lg text-dark"></i> &nbsp; Innovations </p>
                                    <h6 class="fs-16 fw-semibold ff-secondary text-dark ">Category Wise Innovation Reports
                                    </h6>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Section Separator -->
                <hr class="section-divider">
                <div class="row">
                    <div class="section-title text-warning"><i class="fas fa-receipt" style="color: orange"></i>Popular
                        Service</div>
                    <div class="col-xl-3 col-md-6 ">
                        <a href="{{ route('rpt.serviceDetail') }}" class="zoom-card text-decoration-none" target="_blank">
                            <div class="card card-animate pastel-green same-height-card box">
                                <div class="card-body p-3">
                                    <p class="text-uppercase fw-medium text-dark small mb-1"><i
                                            class="fas fa-star fa-lg text-warning"></i>&nbsp; Popular Service</p>
                                    <h6 class="fs-16 fw-semibold ff-secondary text-dark ">Popular Service Reports
                                    </h6>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-xl-3 col-md-6 ">
                        <a href="{{ route('rpt.departmentWiseServiceCountData') }}"
                            class="zoom-card text-decoration-none" target="_blank">
                            <div class="card card-animate pastel-green same-height-card box">
                                <div class="card-body p-3">
                                    <p class="text-uppercase fw-medium text-dark small mb-1"><i
                                            class="fas fa-sitemap fa-lg text-info"></i>&nbsp; Popular Service</p>
                                    <h6 class="fs-16 fw-semibold ff-secondary text-dark ">Department Wise Service Reports
                                    </h6>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <!-- Section Separator -->
                <hr class="section-divider">
                <div class="row">
                    <div class="section-title text-danger"><i class="fas fa-rocket" style="color:red"></i> 100 Days
                        Challenge</div>
                    <div class="col-xl-3 col-md-6 ">
                        <a href="{{ route('rpt.letterA_Detail') }}" class="zoom-card text-decoration-none"
                            target="_blank">
                            <div class="card card-animate pastel-yellow same-height-card box">
                                <div class="card-body p-3">
                                    <p class="text-uppercase fw-medium text-dark small mb-1"><i
                                            class="fas fa-flag-checkered fa-lg text-danger"></i>&nbsp; 100 Days Challenge
                                    </p>
                                    <h6 class="fs-16 fw-semibold ff-secondary text-dark ">100 Days Challenge "A" Reports
                                    </h6>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-xl-3 col-md-6 ">
                        <a href="{{ route('rpt.letterB_Detail') }}" class="zoom-card text-decoration-none"
                            target="_blank">
                            <div class="card card-animate pastel-yellow same-height-card box">
                                <div class="card-body p-3">
                                    <p class="text-uppercase fw-medium text-dark small mb-1"><i
                                            class="fas fa-flag fa-lg text-success"></i>&nbsp; 100 Days Challenge</p>
                                    <h6 class="fs-16 fw-semibold ff-secondary text-dark ">100 Days Challenge "B" Reports
                                    </h6>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-xl-3 col-md-6 ">
                        <a href="{{ route('rpt.departmentWise100DyasChallengeCountData') }}"
                            class="zoom-card text-decoration-none" target="_blank">
                            <div class="card card-animate pastel-yellow same-height-card box">
                                <div class="card-body p-3">
                                    <p class="text-uppercase fw-medium text-dark small mb-1"><i
                                            class="fas fa-tasks fa-lg text-info"></i>&nbsp; 100 Days Challenge</p>
                                    <h6 class="fs-16 fw-semibold ff-secondary text-dark ">Department Wise Challenge Reports
                                    </h6>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <!-- Section Separator -->
                <hr class="section-divider">
                <div class="row">
                    <div class="section-title text-success"><i class="fas fa-broom" style="color: green"></i> Weeding Out
                        Reports</div>
                    <div class="col-xl-3 col-md-6 ">
                        <a href="{{ route('rpt.departmentWiseWeedingOutRecordsCountData') }}"
                            class="zoom-card text-decoration-none" target="_blank">
                            <div class="card card-animate pastel-pink same-height-card box">
                                <div class="card-body p-3">
                                    <p class="text-uppercase fw-medium text-dark small mb-1"><i
                                            class="fas fa-recycle fa-lg text-secondary"></i>&nbsp; Weeding Out</p>
                                    <h6 class="fs-16 fw-semibold ff-secondary text-dark ">Department Wise Weeding Out
                                        Reports</h6>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-xl-3 col-md-6 ">
                        <a href="{{ route('rpt.districtWiseWeedingOutRecordsCountData') }}"
                            class="zoom-card text-decoration-none" target="_blank">
                            <div class="card card-animate pastel-pink same-height-card box">
                                <div class="card-body p-3">
                                    <p class="text-uppercase fw-medium text-dark small mb-1"><i
                                            class="fas fa-trash-alt fa-lg text-danger"></i>&nbsp; Weeding Out</p>
                                    <h6 class="fs-16 fw-semibold ff-secondary text-dark ">District Wise Weeding Out Reports
                                    </h6>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-xl-3 col-md-6 ">
                        <a href="{{ route('rpt.officerWiseWeedingOutRpr') }}" class="zoom-card text-decoration-none"
                            target="_blank">
                            <div class="card card-animate pastel-blue same-height-card box">
                                <div class="card-body p-3">
                                    <p class="text-uppercase fw-medium text-dark small mb-1"><i
                                            class="fas fa-users fa-lg text-primary"></i> &nbsp; Weeding Out </p>
                                    <h6 class="fs-16 fw-semibold ff-secondary text-dark ">Officer Wise Weeding Out Reports
                                    </h6>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-xl-3 col-md-6 ">
                        <a href="{{ route('rpt.weedingOutDetail', ['wor_by_ias' => 1]) }}"
                            class="zoom-card text-decoration-none" target="_blank">
                            <div class="card card-animate pastel-blue same-height-card box">
                                <div class="card-body p-3">
                                    <p class="text-uppercase fw-medium text-dark small mb-1"><i
                                            class="fas fa-user-tie fa-lg text-secondary"></i> &nbsp; Weeding Out </p>
                                    <h6 class="fs-16 fw-semibold ff-secondary text-dark ">Weeding Out Reports By IAS</h6>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-xl-3 col-md-6 ">
                        <a href="{{ route('rpt.weedingOutDetail', ['wor_by_ips' => 2]) }}"
                            class="zoom-card text-decoration-none" target="_blank">
                            <div class="card card-animate pastel-blue same-height-card box">
                                <div class="card-body p-3">
                                    <p class="text-uppercase fw-medium text-dark small mb-1"><i
                                            class="fas fa-shield-alt fa-lg text-danger"></i> &nbsp; Weeding Out </p>
                                    <h6 class="fs-16 fw-semibold ff-secondary text-dark ">Weeding Out Reports By IPS</h6>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-xl-3 col-md-6 ">
                        <a href="{{ route('rpt.weedingOutDetail', ['wor_by_ifs' => 3]) }}"
                            class="zoom-card text-decoration-none" target="_blank">
                            <div class="card card-animate pastel-blue same-height-card box">
                                <div class="card-body p-3">
                                    <p class="text-uppercase fw-medium text-dark small mb-1"><i
                                            class="fas fa-leaf fa-lg text-success"></i> &nbsp; Weeding Out </p>
                                    <h6 class="fs-16 fw-semibold ff-secondary text-dark ">Weeding Out Reports By IFS</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Section Separator -->
                <hr class="section-divider">
                <div class="row">
                    <div class="section-title" style="color: rgb(0, 145, 255)">
                        <i class="fas fa-receipt" style="color: rgb(0, 145, 255)"></i>ST/SC Scheme Information
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <a href="{{ route('rpt.stSCSchemeDetailsList') }}" class="zoom-card text-decoration-none"
                            target="_blank">
                            <div class="card card-animate pastel-green same-height-card box">
                                <div class="card-body p-3">
                                    <p class="text-uppercase fw-medium text-dark small mb-1">
                                        <i class="fas fa-users fa-lg text-info"></i>&nbsp; ST/SC Scheme Information
                                    </p>
                                    <h6 class="fs-16 fw-semibold ff-secondary text-dark">
                                        ST/SC Scheme Information
                                    </h6>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <a href="{{ route('rpt.getDepartmentWiseSTSCCount') }}"
                            class="zoom-card text-decoration-none" target="_blank">
                            <div class="card card-animate pastel-green same-height-card box">
                                <div class="card-body p-3">
                                    <p class="text-uppercase fw-medium text-dark small mb-1">
                                        <i class="fas fa-sitemap fa-lg text-info"></i>&nbsp; ST/SC Scheme Information
                                    </p>
                                    <h6 class="fs-16 fw-semibold ff-secondary text-dark">Department Wise ST/SC Scheme Information
                                    </h6>
                                </div>
                            </div>
                        </a>
                    </div>


                </div>




            </div>
            <!-- container-fluid -->
        </div>
        <!-- End Page-content -->


    </div>
@endsection

@section('scripts')
    {{-- <script src="https://unpkg.com/lottie-web@latest/build/player/lottie.min.js"></script> --}}
    <script src="{{ asset('admin-assets/lottiefiles/lottie.min.js') }}"></script>
    <script>
        lottie.loadAnimation({
            container: document.getElementById('lottie-loader'), // the dom element
            renderer: 'svg', // recommended: 'svg' or 'canvas'
            loop: true,
            autoplay: true,
            path: '{{ asset('admin-assets/lottiefiles/desktop_loader.json') }}' // path to your animation JSON file
        });
    </script>
@endsection
