@extends('admin.layouts.stateDashboardLayout')
@section('title', 'Manage Users')
<link href="{{ asset('admin-assets/css/gg-asset.css')}}" rel="stylesheet" type="text/css" />
@section('styles')
    <style>
        .custom-mt {
    margin-top: 4rem; /* or whatever spacing you need */
}
    </style>
@endsection


@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">Credential Create By Email</h4>
                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-lg-12">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                            </div>
                        @endif
                      @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                        <form action="{{ route('admin.userCreateByEmail') }}" method="post" id="userForm">
                            @csrf

                            <!-- Profile Mapping Card -->
                            <div class="card mb-4">
                                <div class="card-body">
                                    <h5 class="mb-3"><strong> Credential Create By Email</strong></h5>
                                    <div class="row gy-4">
                                        <div class="col-xxl-4 col-md-6">
                                            <label for="email" class="form-label">Enter Email <span class="redastrick">*</span></label>
                                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter Designation" required>
                                            @error('email')<div class="text-danger">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                </div>
                            </div>


                                    <div class="align-items-center mt-4 text-center">
                                        <button type="reset" class="btn btn-light btn-label"><i class="ri-arrow-left-line label-icon align-middle fs-16 me-2"></i>Reset</button>
                                        &nbsp;&nbsp;&nbsp;
                                        <button type="submit" class="btn btn-success btn-label"><i class="ri-arrow-right-line label-icon align-middle fs-16 ms-2"></i>Submit</button>
                                    </div>

                        </form>
                    </div>
                </div>



                <!--end col-->
            </div>

        </div>
    </div>
@endsection

@section('scripts')
    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
    <!-- Include Select2 JS -->
    {{-- <script src="{{ asset('admin-assets/js/select2.min.js')}}"></script> --}}
    <!-- Include Select2 CSS -->
    {{-- <script src="{{ asset('admin-assets/js/select2.min.css')}}"></script> --}}
    <script>
    </script>
@endsection
