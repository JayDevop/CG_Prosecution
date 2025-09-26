@extends($layout)
{{-- @section('title', 'Dashboard') --}}
@section('styles')
@endsection

@section('scripts')
{{-- <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet"> --}}
{{-- <script src="{{ asset('admin-assets/js/pages/listjs.init.js')}}"></script> --}}
<!-- Sweet Alerts js -->
{{-- <script src="{{ asset('admin-assets/libs/sweetalert2/sweetalert2.min.js')}}"></script> --}}
<script src="{{ asset('admin-assets/js/pages/password-addon.init.js')}}"></script>
@endsection
<style>
.ri-eye-fill{
    color: #000!important;
}
</style>

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Password Change Option</h4>
                        {{-- <a class="nav-link menu-link" href="{{ route('admin.profileManualUpdate') }}">
                            <i class="ri-shield-user-line"></i> <span data-key="t-widgets">Dashboard</span>
                        </a> --}}
                        {{-- <a href="{{ route('admin.dashboardData') }}" class="btn btn-primary btn-sm" aria-label="Home">
                            <i class="ri-dashboard-2-line fs-5"></i> Dashboard
                        </a> --}}
                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="card mt-2">
                        <div class="card-body p-4">
                            <div class="text-center mt-3 mb-5">
                                {{-- <a href="{{ route('public.home') }}" class="btn btn-primary" aria-label="Home">
                                    <i class="ri-home-4-fill fs-5"></i>
                                </a> --}}
                                <h5 class="text-primary">Change Your Password</h5>
                                {{-- <p class="text-muted">Change Your Password</p> --}}
                            </div>
                            <div class="p-2 mt-1">
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <!-- Show Success Message -->
                                @if(session('success'))
                                    <div class="alert alert-success">{{ session('success') }}</div>
                                @endif

                                <!-- Show Error Message -->
                                @if(session('error'))
                                    <div class="alert alert-danger">{{ session('error') }}</div>
                                @endif
                                <form  action="{{ route('auth.passwordUpdate') }}" method="post" autocomplete="off">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="password" class="form-label">New Password *</label>
                                        <div class="position-relative auth-pass-inputgroup mb-3">
                                            <input type="password" class="form-control pe-5 password-input"
                                                placeholder="Enter New password" id="password-input" name="new_password">
                                            <button
                                                class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon"
                                                type="button" id="password-addon"><i
                                                    class="ri-eye-fill align-middle"></i></button>
                                        </div>
                                    </div>

                                    <div class="mb-3">

                                        <label class="form-label" for="password-input">Confirm New Password *</label>
                                        <div class="position-relative auth-pass-inputgroup mb-3">
                                            <input type="password" class="form-control pe-5 password-input"
                                                placeholder="Enter Confirm New password" id="password-input" name="confirm_password">
                                            <button
                                                class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon"
                                                type="button" id="password-addon"><i
                                                    class="ri-eye-fill align-middle"></i></button>
                                        </div>
                                    </div>


                                    <div class="mt-4">
                                        <button class="btn btn-primary w-100" type="submit">Change Password</button>
                                    </div>

                                    <!-- <h5 style="text-align: center;margin-top: 10px;"><a href="dashboard" style="font-size: 14px;"><i class="bx bx-left-arrow-alt"></i> Back to HomePage</a></h5> -->

                                </form>
                            </div>
                        </div>
                        <!-- end card body -->
                    </div>
                    <!-- end card -->

                </div>
            </div>
            <!--end row-->

        </div>

    </div>
    <!-- container-fluid -->
</div>
<!-- End Page-content -->

</div>
@endsection
