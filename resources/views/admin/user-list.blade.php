@extends('admin.layouts.stateDashboardLayout')
@section('title', 'Manage Users')
<link href="{{ asset('admin-assets/css/gg-asset.css') }}" rel="stylesheet" type="text/css" />
@section('styles')
<style>
    .card-body {
  overflow-x: auto;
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
                            <h4 class="mb-sm-0">Manage Users</h4>

                        </div>
                    </div>
                </div>
                <!-- end page title -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                                    <h5 class="card-title mb-1 mb-md-0">Users List</h5>
                                    <h6 class="text-danger small mb-0">Note: [at] replaces @, [dot] replaces "."</h6>
                                </div>
                            </div>
                            <div class="card-body table-responsive">
                                <table id="tbl_users" class="display table table-bordered" style="width:100%">
                                    <thead class="table-light">
                                        <tr>
                                            <th>SR</th>
                                            <th>User Code</th>
                                            <th>Name</th>
                                            <th>Role & Designation</th>
                                            <th>Email</th>
                                            <th>Contact</th>
                                            <th>User Level</th>
                                            <th>District/Circle/Department</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="8" class="text-center">Loading....</td>
                                        </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end col-->
            </div>

        </div>
    </div>
@endsection

@section('scripts')
    <link href="{{ asset('admin-assets/css/jquery.dataTables.min.css') }}" rel="stylesheet" type="text/css">
    </link>
    <script src="{{ asset('admin-assets/js/jquery.dataTables.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('#officer').select2({
                placeholder: "Select Officer",
                allowClear: true,
                dropdownParent: $('#officer').parent() // set this to the correct container
            });
        });




        $(document).ready(function() {
            $('#user_level').on('change', function() {
                var userLevelId = $(this).val();

                $('#role').html('<option value="">Loading...</option>');
                $('.div_division').addClass('d-none');
                $('#circle_id').prop('required', false);
                $('.div_district').addClass('d-none');
                $('#district').prop('required', false);
                $('.div_department').addClass('d-none');
                $('#department').prop('required', false);

                if (userLevelId) {
                    $.ajax({
                        url: "{{ route('cip.getUserRoleByLevel') }}",
                        type: 'GET',
                        data: {
                            user_level_id: userLevelId
                        },
                        success: function(response) {
                            $('#role').empty();
                            $('#role').append('<option value="">Select Role</option>');

                            if (response.length > 0) {
                                $.each(response, function(index, role) {
                                    $('#role').append('<option value="' + role
                                        .user_role_id + '">' + role.user_role_name +
                                        '</option>');
                                });
                            } else {
                                $('#role').append(
                                    '<option value="">No roles available</option>');
                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                            $('#role').html('<option value="">Something went wrong</option>');
                        }
                    });

                    if (userLevelId == 4) {
                        $('.div_division').removeClass('d-none');
                        $('#division').prop('required', true);
                    } else if (userLevelId == 5) {
                        $('.div_district').removeClass('d-none');
                        $('#district').prop('required', true);
                    } else if (userLevelId == 6) {
                        $('.div_department').removeClass('d-none');
                        $('#department_id').prop('required', true);
                    }
                } else {
                    $('#role').html('<option value="">Select Role</option>');
                }
            });

            $('#role').on('change', function() {
                var userRoleId = $(this).val();

                $('#officer').html('<option value="">Loading...</option>');
                $('#officer_name').val('');
                $('#email').val('');

                if (userRoleId) {
                    $.ajax({
                        url: "{{ route('cip.getOfficersByRole') }}",
                        type: 'GET',
                        data: {
                            user_role_id: userRoleId
                        },
                        success: function(response) {
                            $('#officer').empty();
                            $('#officer').append('<option value="">Select Officer</option>');

                            if (response.length > 0) {
                                $.each(response, function(index, officer) {
                                    // Add officer options with data attributes
                                    $('#officer').append(
                                        '<option value="' + officer.officer_id +
                                        '" ' +
                                        'data-officer_name="' + officer.name_en +
                                        '" ' +
                                        'data-email="' + officer.email + '">' +
                                        '> ' +
                                        officer.name_en + ' (' + officer
                                        .offical_id + ') [' + officer.batch +
                                        '-batch]</option>'
                                    );
                                });
                            } else {
                                $('#officer').append(
                                    '<option value="">No officers data available</option>');
                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                            $('#officer').html(
                            '<option value="">Something went wrong</option>');
                        }
                    });
                } else {
                    $('#officer').html('<option value="">Select officer</option>');
                }
            });

            $('#officer').on('change', function() {
                var selectedOption = $(this).find('option:selected');
                var officer_name = selectedOption.data('officer_name') || '';
                var email = selectedOption.data('email') || '';

                $('#officer_name').val(officer_name);
                $('#email').val(email);
            });


            // Submit form using AJAX
            $("#userForm").on("submit", function(e) {
                e.preventDefault();

                var isValid = true;
                var errorMessage = "";

                // Validate input and select fields
                $("#userForm input, #userForm select").each(function() {
                    if ($(this).is("select")) {
                        if ($(this).attr("id") !== "circle_id" && $(this).attr("id") !==
                            "district") {
                            if ($(this).val() === "" || $(this).val() === "Select" || $(this)
                            .val() === "Select District") {
                                isValid = false;
                                errorMessage = "Input fields are mandatory";
                                $(this).addClass("is-invalid");
                            } else {
                                $(this).removeClass("is-invalid");
                            }
                        }
                    } else {
                        if ($(this).val().trim() === "") {
                            isValid = false;
                            errorMessage = "Input fields are mandatory";
                            $(this).addClass("is-invalid");
                        } else {
                            $(this).removeClass("is-invalid");
                        }
                    }
                });

                // If validation fails, show an error message
                if (!isValid) {
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: errorMessage,
                        confirmButtonText: "ok"
                    });
                    return;
                }

                if ($("#circle_id").val() === "Select Circle" || $("#circle_id").val() === "") {
                    $("#circle_id").val("");
                }

                if ($("#district").val() === "Select District" || $("#district").val() === "") {
                    $("#district").val("");
                }

                // Form Data Collection
                var fd = new FormData(this);

                // Show confirmation dialog before submitting
                Swal.fire({
                    title: "Confirm All data before submit",
                    icon: "warning",
                    showConfirmButton: true,
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "No, Cancel"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('admin.userCreate') }}",
                            type: 'post',
                            data: fd,
                            contentType: false,
                            processData: false,
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire({
                                        icon: "success",
                                        title: "User Successfully Added!",
                                        text: "Username: " + response.username,
                                        confirmButtonText: "ok",
                                    }).then(() => {
                                        location.reload(); // Refresh Page
                                    });
                                }
                            },
                            error: function(xhr) {
                                if (xhr.status === 400) {
                                    let errors = xhr.responseJSON.errors;
                                    let errorText = Object.values(errors).map(error =>
                                        error[0]).join("\n");
                                    Swal.fire({
                                        icon: "error",
                                        title: "Error",
                                        text: errorText,
                                    });
                                } else {
                                    Swal.fire({
                                        icon: "error",
                                        title: "Error",
                                        text: errorText,
                                    });
                                }
                            },
                        });
                    }
                });
            });

            let currentDate = new Date();
            let formattedDateTime = currentDate.toLocaleDateString('en-GB').split('/').reverse().join('-') + '_' +
                currentDate.toLocaleTimeString('en-GB').replace(/:/g, '-');
            // Load user table on page load
            loadUserTable(formattedDateTime);
        });


        function loadUserTable(formattedDateTime) {
            $.ajax({
                url: "{{ route('admin.userListAjax') }}",
                type: "GET",
                dataType: "json",
                success: function(response) {
                    let tableBody = $("#tbl_users tbody");
                    tableBody.empty();

                    $.each(response.users, function(index, user) {
                        // console.log(user);

                        let statusBadge = user.is_active === 'Y' ?
                            '<div class="badge rounded-pill bg-success w-100">Active</div>' :
                            '<div class="badge rounded-pill bg-danger w-100">Inactive</div>';

                        let passwordReset = `
                    <button class="btn btn-sm btn-warning reset-password" onclick="resetPassword('${user.user_id}')">
                        🔄 Reset
                    </button>
                `;
                        let email = user.user_email;
                        if (email) {
                            email = email.replace('@', '[at]').replace(/\./g, '[dot]');
                        }

                        let row = `
                    <tr>
                        <td>${index + 1}</td>
                        <td><b>${user.user_code}</b></td>
                        <td>${user.user_full_name}</td>
                        <td>${user.user_role_designation}</td>
                       <td>${email}</td>
                        <td>${user.user_mobile}</td>
                        <td>${user.user_level_name}</td>
                        <td>${user.dist_dept_circle}</td>
                        <td>${statusBadge}</td>
                        <td>${passwordReset}</td>

                    </tr>
                `;
                        tableBody.append(row);
                    });

                    // Destroy existing instance before re-initializing
                    if ($.fn.DataTable.isDataTable("#tbl_users")) {
                        $("#tbl_users").DataTable().destroy();
                    }

                    // Reinitialize DataTable with pagination and Excel button
                    $("#tbl_users").DataTable({
                        responsive: true,
                        autoWidth: false, // Optional: disables fixed widths
                        destroy: true,
                        pageLength: 10,
                        dom: 'Bfrtip',
                        buttons: [{
                            extend: 'excelHtml5',
                            text: '📥 एक्सेल डाउनलोड',
                            title: 'Register_User_List_' +
                            formattedDateTime, // Excel Sheet Title
                            filename: 'Register_User_List_' +
                            formattedDateTime, // Downloaded File Name
                            className: 'btn mb-2'
                        }],
                        language: {
                            search: "🔍 खोजें:",
                            lengthMenu: "प्रति पृष्ठ _MENU_ रिकॉर्ड्स दिखाएँ",
                            // info: "_TOTAL_ में से _START_ से _END_ तक दिखा रहे हैं",
                            // paginate: {
                            //     previous: "⏮️ पिछला",
                            //     next: "अगला ⏭️"
                            // }
                        }
                    });
                },
                error: function() {
                    alert("Error while loading data..");
                }
            });
        }

        function resetPassword(userId) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You want to reset this user's password.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, reset it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('user.resetPassword') }}",
                        method: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            user_id: userId
                        },
                        success: function(response) {
                            if (response.status) {
                                Swal.fire({
                                    title: 'Success!',
                                    html: response.message,
                                    icon: 'success',
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    title: 'Error!',
                                    text: response.message,
                                    icon: 'error'
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Something went wrong. Please try again.',
                                icon: 'error'
                            });
                        }
                    });
                }
            });
        };
    </script>
@endsection
