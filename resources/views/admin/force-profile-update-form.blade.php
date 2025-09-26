@extends('admin.layouts.adminLayout')
@section('title', 'Manage Users')
<link href="{{ asset('admin-assets/css/gg-asset.css') }}" rel="stylesheet" type="text/css" />
@section('styles')
    <style>
        .custom-mt {
            margin-top: 4rem;
            /* or whatever spacing you need */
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
                            <h4 class="mb-sm-0">Profile Registration</h4>
                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-lg-12">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <form action="{{ route('admin.profileSubmit') }}" method="post" id="userForm">
                            @csrf

                            <!-- Profile Mapping Card -->
                            <div class="card mb-4">
                                <div class="card-body">
                                    <h5 class="mb-3"><strong>Profile Mapping</strong>
                                    {{-- <small style="color: red; font-weight: bold;">[ यूजर लेवल CIRCLE की स्थिति में ऑफिसर रोल IFS का चयन किया जाना उचित होगा| ]</small> --}}
                                    </h5>

                                    <div class="row gy-4">
                                        <div class="col-xxl-4 col-md-6">
                                            <label for="user_level" class="form-label">User Level <span
                                                    class="redastrick">*</span></label>
                                            <select id="user_level" name="user_level" class="form-select mb-3" required>
                                                <option value="">Select Level</option>
                                                @foreach ($userLevelList as $level)
                                                    <option value="{{ $level->user_level_id }}">
                                                        {{ ucfirst($level->user_level_name) }}</option>
                                                @endforeach
                                            </select>
                                            @error('user_level')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-xxl-4 col-md-6" id="district_div" style="display: none;">
                                            <label for="district" class="form-label">District</label>
                                            <select name="district" id="district" class="form-select mb-3">
                                                <option value="">Select District</option>
                                                @foreach ($districtList as $district)
                                                    <option value="{{ $district->district_lgd_code }}">
                                                        {{ $district->district_name_en }} (
                                                        {{ $district->district_name_hi }} )</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-xxl-4 col-md-6" id="department_div" style="display: none;">
                                            <label for="department" class="form-label">Department</label>
                                            <select name="department" id="department" class="form-select mb-3">
                                                <option value="">Select Department</option>
                                                @foreach ($deptList as $dept)
                                                    <option value="{{ $dept->department_id }}">
                                                        {{ $dept->department_name_en }} ( {{ $dept->department_name_hi }}
                                                        )</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-xxl-4 col-md-6" id="circle_div" style="display: none;">
                                            <label for="circle" class="form-label">Cicle</label>
                                            <select name="circle" id="circle" class="form-select mb-3">
                                                <option value="">Select Circle</option>
                                                @foreach ($circleList as $circle)
                                                    <option value="{{ $circle->circle_id }}">{{ $circle->circle_name_en }}
                                                        ({{ $circle->circle_name_hi }})</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Officer Mapping Card -->
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="mb-3"><strong>Officer Mapping</strong></h5>
                                    <div class="row gy-4">
                                        <div class="col-xxl-4 col-md-6">
                                            <label for="officer_role" class="form-label">Officer Role <span
                                                    class="redastrick">*</span></label>
                                            <select class="form-select mb-3" id="officer_role" name="officer_role" required>
                                                <option value="">Select Role</option>
                                                @foreach ($roleList as $role)
                                                    <option value="{{ $role->user_role_id }}">{{ $role->user_role_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('officer_role')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-xxl-4 col-md-6">
                                            <label for="officer_list" class="form-label">Officer List <span
                                                    class="redastrick">* &nbsp;</span><span style="color: blue;">[ Officer
                                                    Name-Batch-Official id ]</span></label>
                                            <select class="form-select mb-3 select2" id="officer_list" name="officer_list"
                                                required>
                                                <option value="">Select Officer</option>
                                            </select>
                                            @error('officer_list')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-xxl-4 col-md-6">
                                            <label for="designation_text" class="form-label">Officer Designation <span
                                                    class="redastrick">*</span></label>
                                            <input type="text" class="form-control" id="designation_text"
                                                name="designation_text" placeholder="Enter Designation" required>
                                            @error('designation_text')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-xxl-4 col-md-6">
                                            <label for="mobile_no" class="form-label">Officer Mobile No <span
                                                    class="redastrick">*</span></label>
                                            <input type="text" class="form-control" id="mobile_no" name="mobile_no"
                                                placeholder="Enter Mobile Number" maxlength="10" required
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                            @error('mobile_no')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-xxl-4 col-md-6 custom-mt">
                                            <label for="email_id" class="form-label">Official Email Id : <span
                                                    style="color: blue;">{{ session('user_email') }}</span></label>
                                        </div>
                                    </div>

                                    <div class="align-items-center mt-4 text-center">
                                        <button type="reset" class="btn btn-light btn-label"><i
                                                class="ri-arrow-left-line label-icon align-middle fs-16 me-2"></i>Reset</button>
                                        &nbsp;&nbsp;&nbsp;
                                        <button type="submit" class="btn btn-success btn-label"><i
                                                class="ri-arrow-right-line label-icon align-middle fs-16 ms-2"></i>Submit</button>
                                    </div>
                                </div>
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
        $(document).ready(function() {
            $('#officer_list').select2({
                placeholder: "Select Officer",
                allowClear: true,
                dropdownParent: $('#officer_list').parent() // set this to the correct container
            });
        });
        $(document).ready(function() {
            $('#user_level').on('change', function() {
             var selectedVal = parseInt($(this).val());
            if(selectedVal == 4){
                $('#officer_role').html('<option value="">Select Role</option><option value="3">IFS</option>');
            } else {
                // Reset to full role list if needed
                var allOptions = `
                    <option value="">Select Role</option>
                    @foreach ($roleList as $role)
                        <option value="{{ $role->user_role_id }}">{{ $role->user_role_name }}</option>
                    @endforeach
                `;
                $('#officer_role').html(allOptions);
            }
        });

            // Handle user level change
            $('#user_level').on('change', function() {
                // for selected tag reset
                $('#district').val('').prop('required', false);
                $('#department').val('').prop('required', false);
                $('#circle').val('').prop('required', false);

                var selected = parseInt($(this).val());

                if (selected === 5) {
                    $('#district_div').show();
                    $('#district').prop('required', true);
                } else {
                    $('#district_div').hide();
                    $('#district').prop('required', false);
                }

                if (selected === 6) {
                    $('#department_div').show();
                    $('#department').prop('required', true);
                } else {
                    $('#department_div').hide();
                    $('#department').prop('required', false);
                }

                if (selected === 4) {
                    $('#circle_div').show();
                    $('#circle').prop('required', true);
                } else {
                    $('#circle_div').hide();
                    $('#circle').prop('required', false);
                }
            });


            // Handle officer role change and fetch officer list via AJAX
            $('#officer_role').on('change', function() {
                $('#officer_list').val('');
                $('#officer_list').val('').trigger('change');
                var roleId = $(this).val();

                if (roleId !== '') {
                    $.ajax({
                        url: `/get-officers-by-role/${roleId}`, // pass the roleId directly in URL
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            var officerOptions = '<option value="">Select Officer</option>';
                            $.each(data, function(index, officer) {
                                let increment = index + 1;
                                officerOptions += '<option value="' + officer
                                    .officer_id + '">' + '> ' + officer.name_en + '-' +
                                    officer.batch + '-' + officer.offical_id +
                                    '</option>';
                            });
                            $('#officer_list').html(officerOptions);
                        },
                        error: function() {
                            alert('Failed to fetch officers. Please try again.');
                        }
                    });
                } else {
                    $('#officer_list').html('<option value="">Select Officer</option>');
                }
            });


        });
    </script>
@endsection
