@extends('admin.layouts.hundredDaysLayout')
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
                                        <h4 class="fs-16 mb-1">Welcome to 100 Days Challenge Portal!</h4>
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

                            <div class="loader-screen">
                                <div style="text-align: center;">
                                    <div id="lottie-loader" style="width: 500px; height: 500px; margin: auto;"></div>
                                    <p style="font-size: 22px; color: #e74c3c; font-weight: bold;">
                                        This page is under development<br>Please check back later
                                    </p>
                                </div>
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
@endsection
