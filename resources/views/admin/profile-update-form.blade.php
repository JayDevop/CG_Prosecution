@extends('admin.layouts.adminLayout')
@section('title', 'Manage Users')

@section('styles')
    <style>

        .custom-mt {
    margin-top: 4rem; /* or whatever spacing you need */

        }
        .readonly-select + .select2-container .select2-selection {
    background-color: #e9ecef !important;
    pointer-events: none;
    touch-action: none;
    opacity: 0.8;
}

.readonly-input {
    background-color: #e9ecef !important;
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
                            <h4 class="mb-sm-0">Profile Update</h4>
                            {{-- <a href="{{ route('admin.dashboardData') }}" class="btn btn-primary btn-sm" aria-label="Home">
                                <i class="ri-dashboard-2-line fs-5"></i> Dashboard
                            </a> --}}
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
                        {{-- @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif --}}

                        <form action="{{ route('admin.profileManualSubmit') }}" method="post" id="userForm" onsubmit="return confirmSubmit()">
                            @csrf
                         <!-- Officer Mapping Card -->
                            <input type="hidden" id="user_map_id" name="user_map_id" value="{{ $data->user_map_id ?? '' }}">
                            <div class="card">
                                <div class="card-body">

                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="mb-0">
                                            <strong>Officer Mapping : </strong>
                                            <span>&nbsp; [ Official Email Id :
                                                <span style="color: blue;">{{ session('user_email') }}</span> ]
                                            </span>
                                        </h5>
                                        {{-- <a href="{{ route('admin.dashboardData') }}" class="btn btn-primary">Home</a> --}}
                                    </div>
                                    <hr>
                                        <br>
                                        {{-- <label>Is Need To Transfer Officer ? </label> --}}
                                        <strong class="text-bold">Do you want to update the in-charge officer's details?</strong>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="is_transfer_officer" id="is_transfer_yes" value="1">
                                        <label class="form-check-label" for="is_transfer_yes">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="is_transfer_officer" id="is_transfer_no" value="0" checked>
                                        <label class="form-check-label" for="is_transfer_no">No</label>
                                    </div><br><br>

                                    <div class="row gy-4">

                                     <div class="col-xxl-4 col-md-6">
                                            <label for="officer_role" class="form-label">Officer Role <span class="redastrick">*</span></label>
                                            <select class="form-select mb-3" id="officer_role" name="officer_role" required>
                                                <option value="">Select Role</option>
                                                @foreach ($roleList as $role)
                                                    <option value="{{ $role->user_role_id }}"
                                                        {{ $role->user_role_id == $data->role_id ? 'selected' : '' }}>{{ $role->user_role_name }}</option>
                                                @endforeach
                                            </select>
                                            @error('officer_role')<div class="text-danger">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-xxl-4 col-md-6">
                                             <label for="officer_list" class="form-label">Officer List <span class="redastrick">* &nbsp;</span><span style="color: blue;">[ officer name-batch-official id ]</span></label>
                                            <select class="form-select mb-3 select2" id="officer_list" name="officer_list" required>
                                                <option value="">Select Officer</option>
                                                @foreach ($officers as $officer)
                                                <option value="{{ $officer->officer_id }}"
                                                    {{ $officer->officer_id == $data->officer_id ? 'selected' : '' }}>
                                                    {{ $officer->name_en }}-{{ $officer->batch }}-{{ $officer->offical_id }}
                                                </option>
                                            @endforeach
                                            </select>
                                            @error('officer_list')<div class="text-danger">{{ $message }}</div>@enderror
                                        </div>

                                        <div class="col-xxl-4 col-md-6">
                                            <label for="designation_text" class="form-label">Officer Designation <span class="redastrick">*</span></label>
                                            <input type="text" class="form-control" id="designation_text" value="{{ $data->designation ?? '' }}" name="designation_text" placeholder="Enter Designation" required>
                                            @error('designation_text')<div class="text-danger">{{ $message }}</div>@enderror
                                        </div>

                                        <div class="col-xxl-4 col-md-6">
                                            <label for="mobile_no" class="form-label">Officer Mobile No <span class="redastrick">*</span></label>
                                            <input type="text" class="form-control" id="mobile_no" value="{{ $data->mobile ?? '' }}" name="mobile_no" placeholder="Enter Mobile Number" maxlength="10" required oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                            @error('mobile_no')<div class="text-danger">{{ $message }}</div>@enderror
                                        </div>


                                    </div><br>
                                    {{-- <div class="row gy-4"> --}}
                                    <div id="transferFields" style="display: none;">
                                        <div class="row">
                                        <div class="col-xxl-4 col-md-6">
                                            <label for="transfer_remark" class="form-label">Transfer Remark <span class="redastrick">*</span></label>
                                            <textarea name="transfer_remark" id="transfer_remark" class="form-control" placeholder="Enter Transfer Remark"></textarea>
                                        </div>

                                        <div class="col-xxl-4 col-md-6">
                                            <label for="transfer_ltr_number" class="form-label">Transfer Letter Number <span class="redastrick">*</span></label>
                                            <input type="text" name="transfer_ltr_number" id="transfer_ltr_number" class="form-control" placeholder="Enter Letter Number">
                                        </div>

                                        <div class="col-xxl-4 col-md-6">
                                            <label for="transfer_ltr_date" class="form-label">Transfer Letter Date <span class="redastrick">*</span></label>
                                            <input type="date" name="transfer_ltr_date" id="transfer_ltr_date" class="form-control">
                                        </div>
                                    </div>
                                    </div>


                                    <div class="align-items-center mt-4 text-center">
                                        <button type="submit" class="btn btn-success btn-label"><i class="ri-arrow-right-line label-icon align-middle fs-16 ms-2"></i>Submit</button>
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
    {{-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script> --}}
    <!-- Include Select2 CSS -->
    {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" /> --}}
    <script>
 $(document).ready(function() {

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
                                    .officer_id + '">' + '> ' + officer.name_en + '-' + officer.batch + '-' + officer.offical_id + '</option>';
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

         function confirmSubmit() {
                return confirm("क्या आप अपनी प्रोफाईल अपडेट करना चाहते है ?");
            }
            $(document).ready(function () {
    function toggleTransferFields() {
        const isChecked = $('input[name="is_transfer_officer"]:checked').val() === '1';

        // Officer list styling & control
        if (isChecked) {
            $('#officer_list').prop('disabled', false).removeClass('readonly-select');
            $('#officer_role').prop('disabled', false).removeClass('readonly-select');
        } else {
            $('#officer_list').prop('disabled', false).addClass('readonly-select');
            $('#officer_role').prop('disabled', false).addClass('readonly-select');
        }

        // Block dropdown open if not transfer
        $('#officer_list').select2({
            minimumResultsForSearch: -1
        });
        $('#officer_role').select2({
            minimumResultsForSearch: -1
        });

        if (!isChecked) {
            $('#officer_list').on('select2:opening', function(e) {
                e.preventDefault();
            });
        } else {
            $('#officer_list').off('select2:opening');
        }

        // Designation field
        $('#designation_text').prop('readonly', !isChecked)
                              .toggleClass('readonly-input', !isChecked);

        // Transfer fields visibility and enable
        $('#transferFields').toggle(isChecked);
        $('#transfer_remark, #transfer_ltr_number, #transfer_ltr_date').prop('disabled', !isChecked);

        // Mobile always editable
        $('#mobile_no').prop('disabled', false);
    }

    $('input[name="is_transfer_officer"]').on('change', toggleTransferFields);
    toggleTransferFields(); // Run on page load
});
            $(document).ready(function () {
        const existingOfficerId = "{{ $data->officer_id ?? '' }}";

        $('#officer_list').on('change', function () {
            const selectedId = $(this).val();
            const showTransferFields = selectedId && selectedId !== existingOfficerId;

            $('#transferFields').toggle(showTransferFields);

            $('#transfer_remark, #transfer_ltr_number, #transfer_ltr_date')
                .prop('required', showTransferFields);
        });

        // Trigger change on page load
        $('#officer_list').trigger('change');
    });
        $(document).ready(function() {

            $('#officer_list').select2({
                placeholder: "Select Officer",
                allowClear: true,
                dropdownParent: $('#officer_list').parent() // set this to the correct container
            });
        });
    </script>
      @if (session('status') === 'success')
      <script>
         Swal.fire({
               icon: 'success',
               title: 'Success!',
               text: '{{ session("statusMsg") }}',
               confirmButtonColor: '#3085d6',
               confirmButtonText: 'OK'
         });
      </script>
      @elseif (session('status') === 'error')
      <script>
         Swal.fire({
               icon: 'danger',
               title: 'Error!',
               text: '{{ session("statusMsg") }}',
               confirmButtonColor: '#3085d6',
               confirmButtonText: 'OK'
         });
      </script>
      @endif
@endsection
