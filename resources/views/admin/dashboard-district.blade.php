@extends('admin.layouts.adminLayout')
{{-- @section('title', 'Dashboard') --}}
@section('styles')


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
                                        <h4 class="fs-16 mb-1">Welcome to Good Governance and Convergence, Chhattisgarh
                                            Portal!</h4>
                                        {{-- <p class="text-muted mb-0">Track the Total Number of Entries Based on
                                            User Role</p> --}}
                                    </div>
                                </div><!-- end card header -->
                            </div>
                            <!--end col-->
                        </div>
                        <!--end row-->

                        <div class="row">
                            {{-- <div id="lottie-loader" style="width: 200px; height: 200px; margin: auto;"></div> --}}

                            {{-- <div class="loader-screen">
                                <div style="text-align: center;">
                                    <div id="lottie-loader" style="width: 500px; height: 500px; margin: auto;"></div>
                                    <p style="font-size: 22px; color: #e74c3c; font-weight: bold;">
                                        This page is under development<br>Please check back later
                                    </p>
                                </div>
                            </div> --}}

                            <div class="row">
                                <div class="col-xl-4 col-md-6">
                                    <!-- card -->
                                    <div class="card card-animate card1">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1 overflow-hidden">
                                                    <p class="text-uppercase fw-medium text-truncate mb-0">
                                                        Total Innovation</p>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-end justify-content-between mt-1">
                                                <div>
                                                    <h4 class="fs-22 fw-semibold ff-secondary mb-2"><span
                                                            class="counter-value" data-target="{{ $dashData->total_innovation }}">{{
                                                            $dashData->total_innovation }}</span> </h4>
                                                    <a href="{{ route('rpt.innovationAllList') }}" class="text-decoration-underline">View</a>
                                                </div>
                                                <div class="avatar-sm flex-shrink-0">
                                                    <span class="avatar-title bg-soft-success rounded fs-3">
                                                        <i class="bx bx-globe text-white"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div><!-- end card body -->
                                    </div><!-- end card -->
                                </div><!-- end col -->

                                <div class="col-xl-8 col-md-6">
                                    <!-- card -->
                                    <div class="card card-height-100">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Category Wise Innovation</h4>
                                            <div class="flex-shrink-0">
                                                <div class="dropdown card-header-dropdown">
                                                    {{-- <a class="text-reset dropdown-btn" href="#"
                                                        data-bs-toggle="dropdown" aria-haspopup="true"
                                                        aria-expanded="false">
                                                        <span class="text-muted">Report<i
                                                                class="mdi mdi-chevron-down ms-1"></i></span>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-end">
                                                        <a class="dropdown-item" href="#">Download Report</a>
                                                        <a class="dropdown-item" href="#">Export</a>
                                                        <a class="dropdown-item" href="#">Import</a>
                                                    </div> --}}
                                                </div>
                                            </div>
                                        </div><!-- end card header -->

                                        <div class="card-body">
                                            <div id="categoryChart"
                                                data-colors='["--vz-primary", "--vz-success", "--vz-warning", "--vz-danger", "--vz-info"]'
                                                class="apex-charts" dir="ltr"></div>
                                        </div>
                                    </div>
                                </div><!-- end col -->



                            </div>
                        </div> <!-- end row-->


                    </div> <!-- end .h-100-->

                </div> <!-- end col -->


            </div>

        </div>
        <!-- container-fluid -->
    </div>
    <!-- End Page-content -->


</div>
@endsection

@section('scripts')
<script src="{{ asset('admin-assets/lottiefiles/lottie.min.js')}}"></script>
<script>
    lottie.loadAnimation({
      container: document.getElementById('lottie-loader'), // the dom element
      renderer: 'svg', // recommended: 'svg' or 'canvas'
      loop: true,
      autoplay: true,
      path: '{{ asset('admin-assets/lottiefiles/desktop_loader.json') }}' // path to your animation JSON file
    });
</script>
<!-- apexcharts -->
<script src="{{ asset('admin-assets/libs/apexcharts/apexcharts.min.js')}}"></script>

<script>
    // const seriesData = {!! collect($dashChartData)->pluck('total_group_innovation')->toJson() !!};
    // const labelData = {!! collect($dashChartData)->pluck('category_name_en')->toJson() !!};
    const seriesData = @json(collect($dashChartData)->pluck('total_group_innovation'));
    const labelData = @json(collect($dashChartData)->pluck('category_name_en'));

    // Check if all values are 0
    const allZero = seriesData.every(val => val === 0);

    if (allZero || seriesData.length === 0) {
        document.getElementById('categoryChart').innerHTML = '<div style="text-align:center; padding: 50px; font-size: 18px;">No data available</div>';
    } else {
        var options = {
            chart: {
                type: 'donut',
                height: 333
            },
            series: seriesData,
            labels: labelData,
            title: {
                text: 'Innovations by Category',
                align: 'center'
            },
            colors: ['#2980b9', '#f39c12', '#27ae60', '#8e44ad', '#d35400', '#2c3e50'],
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        width: 300
                    },
                    legend: {
                        position: 'bottom'
                    },
                    dataLabels: {
                        dropShadow: {
                            enabled: false
                        }
                    },
                    stroke: {
                        show: false
                    }
                }
            }]
        };

        var chart = new ApexCharts(document.querySelector("#categoryChart"), options);
        chart.render();
    }
</script>

<!-- App js -->
{{-- <script src="{{ asset('admin-assets/js/app.js')}}"></script> --}}
@endsection
