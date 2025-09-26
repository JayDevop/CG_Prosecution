@extends('admin.layouts.stateDashboardLayout')
@section('title', '')

@section('styles')
@endsection

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">Basic Elements</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Forms</a></li>
                                    <li class="breadcrumb-item active">Basic Elements</li>
                                </ol>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header align-items-center d-flex">
                                <h4 class="card-title mb-0 flex-grow-1">Contact Us</h4>
                                <div class="flex-shrink-0">
                                    <div class="form-check form-switch form-switch-right form-switch-md">
                                        <label for="form-grid-showcode" class="form-label text-muted">Contact Us</label>
                                        <input class="form-check-input code-switcher" type="checkbox"
                                            id="form-grid-showcode">
                                    </div>
                                </div>
                            </div><!-- end card header -->
                            <div class="card-body">
                                <p class="text-muted"> {{ __('contact-us.contact_us') }}</p>
                            </div>
                            <div id="dynamic-address">
                                {{-- Content will be injected here via AJAX --}}
                            </div>

                            <div id="dynamic-map">
                                {{-- Content will be injected here via AJAX --}}
                            </div>
                        </div>
                    </div>
                    <!--end col-->
                </div>
                <!--end row-->
            </div> <!-- container-fluid -->
        </div><!-- End Page-content -->
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // Show loader before AJAX
            $('#dynamic-address').html('<div class="placeholder-text">Loading...</div>');
            $('#dynamic-map').html('<div class="skeleton-map"></div>');

            $.ajax({
                url: '{{ route('ajax.contactContent') }}',
                method: 'GET',
                data: {
                    locale: '{{ app()->getLocale() }}'
                },
                success: function(response) {

                    if (response.status) {
                        // Render address
                        $('#dynamic-address').html(response.address);

                        // Render the map iframe
                        $('#dynamic-map').html(`
                        <iframe
                            src="${response.map_coordinates}"
                            width="100%"
                            height="650"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>`);
                    } else {
                        $('#dynamic-address').html('<p>Address not available</p>');
                        $('#dynamic-map').html('<p>Map not available</p>');
                    }
                },
                error: function() {
                    $('#dynamic-address').html('<p>Error loading address</p>');
                    $('#dynamic-map').html('<p>Error loading map</p>');
                }
            });
        });
    </script>
@endsection
