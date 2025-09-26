@extends('admin.layouts.stateDashboardLayout')
{{-- @section('title', 'Dashboard') --}}
@section('styles')
{{--
<link href="{{ asset('admin-assets/css/gg-asset.css')}}" rel="stylesheet" type="text/css" /> --}}
<link href="{{ asset('admin-assets/css/all.min.css')}}" rel="stylesheet">

<style>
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
     .section-title {
        font-weight: bold;
        font-size: 18px;
        display: flex;
        align-items: center;
        margin-bottom: 10px;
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
                                        <h4 class="fs-16 mb-1">Welcome to {{ env('DEPARTMENT_NAME', 'Department Name')}}
                                            Portal !</h4>
                                        {{-- <p class="text-muted mb-0">Track the Total Number of Entries Based on
                                            User Role</p> --}}
                                    </div>
                                </div><!-- end card header -->
                            </div>
                            <!--end col-->
                        </div>
                        <!--end row-->

                        {{-- <div class="row"> --}}
                            <div class="row">
                                 <div class="section-title text-primary"><i class="fas fa-lightbulb" style="color: #0d6efd"></i>&nbsp; Notice Board</div>
                                <div class="col-xl-3 col-md-6 zoom-card">
                                    <div class="card card-height-100">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Total Notice Upload</h4>
                                            <div class="flex-shrink-0">
                                                {{-- <button type="button" class="btn btn-soft-danger btn-sm">
                                                    View
                                                </button> --}}
                                                <a href="{{ route('rpt.innovationAllList') }}" class="btn btn-soft-danger btn-sm">
                                                    View
                                                </a>
                                            </div>
                                        </div>

                                        <div class="card-body box">
                                            <div class="row align-items-center">
                                                <div class="col-6">
                                                    <h6 class="text-muted text-uppercase fw-semibold text-truncate fs-25 mb-3"> Notice Upload</h6>
                                                    <h4 class="mb-0 counter-value"
                                                        data-target="23">
                                                        33</h4>
                                                </div>
                                                <div class="col-6">
                                                    <div class="text-center">
                                                        <img src="{{ asset('admin-assets/3DIcon/innovation.webp')}}"
                                                            class="img-fluid zoom-icon" alt=""
                                                            style="height: 50px, width: 50px;">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-xl-3 col-md-6 zoom-card">
                                    <div class="card card-height-100">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Total Tender Upload</h4>
                                            <div class="flex-shrink-0">

                                                <a href="{{ route('rpt.districtWiseInnovationCount') }}" class="btn btn-soft-danger btn-sm">
                                                    View
                                                </a>
                                            </div>
                                        </div>

                                        <div class="card-body box">
                                            <div class="row align-items-center">
                                                <div class="col-6">
                                                    <h6 class="text-muted text-uppercase fw-semibold text-truncate fs-25 mb-3"> Tender Upload</h6>
                                                    <h4 class="mb-0 counter-value"
                                                        data-target="2">44
                                                       </h4>
                                                </div>
                                                <div class="col-6">
                                                    <div class="text-center">
                                                        <img src="{{ asset('admin-assets/3DIcon/innovation2.webp')}}"
                                                            class="img-fluid zoom-icon" alt=""
                                                            style="height: 50px, width: 50px;">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-3 col-md-6 zoom-card">
                                    <div class="card card-height-100">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Total Upload Order</h4>
                                            <div class="flex-shrink-0">
                                                <a href="{{ route('rpt.departmentWiseInnovationCount') }}" class="btn btn-soft-danger btn-sm">
                                                    View
                                                </a>
                                            </div>
                                        </div>

                                        <div class="card-body box">
                                            <div class="row align-items-center">
                                                <div class="col-6">
                                                    <h6 class="text-muted text-uppercase fw-semibold text-truncate fs-30 mb-3"> Order Upload</h6>
                                                    <h4 class="mb-0 counter-value"
                                                        data-target="34">
                                                        24</h4>
                                                </div>
                                                <div class="col-6">
                                                    <div class="text-center">
                                                        <img src="{{ asset('admin-assets/3DIcon/department.webp')}}"
                                                            class="img-fluid zoom-icon" alt=""
                                                            style="height: 50px, width: 50px;">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <br>
                            <div class="row">
                                <div class="section-title text-primary"><i class="fas fa-receipt" style="color: #0d6efd"></i>&nbsp; Events & Image Gallery, Feedback</div>
                                <div class="col-xl-3 col-md-6 zoom-card">
                                    <div class="card card-height-100">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Total Events</h4>
                                            <div class="flex-shrink-0">
                                                <a href="{{ route('rpt.serviceDetail') }}" class="btn btn-soft-danger btn-sm">
                                                    View
                                                </a>
                                            </div>
                                        </div>

                                        <div class="card-body box">
                                            <div class="row align-items-center">
                                                <div class="col-6">
                                                    <h6
                                                        class="text-muted text-uppercase fw-semibold text-truncate fs-25 mb-3">
                                                        Event</h6>
                                                    <h4 class="mb-0 counter-value"
                                                        data-target="33">
                                                        </h4>
                                                </div>
                                                <div class="col-6">
                                                    <div class="text-center">
                                                        <img src="{{ asset('admin-assets/3DIcon/100_days.webp')}}"
                                                            class="img-fluid zoom-icon" alt=""
                                                            style="height: 50px, width: 50px;">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-3 col-md-6 zoom-card">
                                    <div class="card card-height-100">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Total Image Gallery</h4>
                                            <div class="flex-shrink-0">
                                                <a href="{{ route('rpt.letterA_Detail') }}" class="btn btn-soft-danger btn-sm">
                                                    View
                                                </a>
                                            </div>
                                        </div>

                                        <div class="card-body box">
                                            <div class="row align-items-center">
                                                <div class="col-6">
                                                    <h6
                                                        class="text-muted text-uppercase fw-semibold text-truncate fs-25 mb-3">
                                                        Image Gallery</h6>
                                                    <h4 class="mb-0 counter-value"
                                                        data-target="34">34</h4>
                                                </div>
                                                <div class="col-6">
                                                    <div class="text-center">
                                                        <img src="{{ asset('admin-assets/3DIcon/form_a.webp')}}"
                                                            class="img-fluid zoom-icon" alt=""
                                                            style="height: 50px, width: 50px;">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-md-6 zoom-card">
                                    <div class="card card-height-100">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Total Feedback</h4>
                                            <div class="flex-shrink-0">
                                                <a href="{{ route('rpt.letterA_Detail') }}" class="btn btn-soft-danger btn-sm">
                                                    View
                                                </a>
                                            </div>
                                        </div>

                                        <div class="card-body box">
                                            <div class="row align-items-center">
                                                <div class="col-6">
                                                    <h6
                                                        class="text-muted text-uppercase fw-semibold text-truncate fs-25 mb-3">
                                                        Feedback</h6>
                                                    <h4 class="mb-0 counter-value"
                                                        data-target="4">34</h4>
                                                </div>
                                                <div class="col-6">
                                                    <div class="text-center">
                                                        <img src="{{ asset('admin-assets/3DIcon/form_a.webp')}}"
                                                            class="img-fluid zoom-icon" alt=""
                                                            style="height: 50px, width: 50px;">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>




                            {{--
                        </div> --}}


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
{{-- <script src="https://unpkg.com/lottie-web@latest/build/player/lottie.min.js"></script> --}}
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
@endsection
