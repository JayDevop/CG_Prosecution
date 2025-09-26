@extends('admin.layouts.stateDashboardLayout')
@section('title', 'Manage Officers')

@section('styles')
<style>
    .redastrick {
        color: red;
    }


    .fieldName {
        flex: 0 0 40%;
        text-align: left;
        color: #012a53;
        font-size: 14px;
    }

    .colon {
        flex: 0 0 5%;
        text-align: center;
        color: #012a53;
    }

    .fieldValue {
        flex: 1;
        text-align: left;
        color: #012A53;
        font-size: 14px;
        font-weight: 500;
    }

    .modal-header {
        box-shadow: 0 0 12px -6px rgba(0, 0, 0, 0.3);
    }

    .modal-footer {
        box-shadow: 0 0 12px -6px rgba(0, 0, 0, 0.3);
    }
    .table-light {
    /* --vz-table-color: #000;
    --vz-table-bg: #d3e9ff; */
    --vz-table-color: #ffffff;
    --vz-table-bg: #12285f;
    }
    .text-bg-primary {
        color: #fff !important;
        background-color: #cf7035!important;
    }
    tbody, td, tfoot, th, thead, tr {
        border-color: inherit;
        border-style: solid;
        border-width: 0;
        border-color: #cfd4e1;
        text-align: center;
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
                        <h4 class="mb-sm-0">Master Officers Data</h4>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header align-items-center d-flex">
                            <h4 class="card-title mb-0 flex-grow-1">Add New Officer</h4>

                        </div><!-- end card header -->
                        <div class="card-body">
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
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif
                            <form action="{{ route('admin.saveOfficer') }}" method="post">
                                <div class="row gy-4">
                                    @csrf
                                    <div class="col-xxl-2 col-md-6">
                                        <div>
                                            <label for="role" class="form-label">Select Role <span class="redastrick">*</span></label>
                                            <select class="form-select mb-3" id="role" name="role">
                                                <option value="" selected disabled>Select Role </option>
                                                @foreach ($masterUserRole as $role)
                                                    <option value="{{$role->user_role_id}}">{{$role->user_role_name}}</option>
                                                @endforeach
                                            </select>
                                            @error('role')
                                            <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-xxl-4 col-md-6">
                                        <div>
                                            <label for="officer_name_en" class="form-label">Officer Name <small>(In English)</small> <span class="redastrick">*</span></label>
                                            <input type="text" class="form-control" id="officer_name_en" name="officer_name_en" placeholder="Enter Officer name in english" required>
                                            @error('officer_name_en')
                                            <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-xxl-4 col-md-6">
                                        <div>
                                            <label for="officer_name_hi" class="form-label">Officer Name <small>(In Hindi)</small> <span class="redastrick">*</span></label>
                                            <input type="text" class="form-control" id="officer_name_hi" name="officer_name_hi" placeholder="Enter Officer name in english" required>
                                            @error('officer_name_hi')
                                            <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-xxl-2 col-md-6">
                                        <div>
                                            <label for="batch" class="form-label">Select Batch <span class="redastrick">*</span></label>
                                            <select name="batch" id="batch" class="form-select" required>
                                                @for ($year = date('Y'); $year >= 1970; $year--)
                                                    <option value="{{ $year }}" {{ isset($selectedYear) && $selectedYear == $year ? 'selected' : '' }}>
                                                        {{ $year }}
                                                    </option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xxl-2 col-md-6">
                                        <div>
                                            <label for="official_id" class="form-label">Official Id <span class="redastrick">*</span></label>
                                            <input type="number" class="form-control" id="official_id" name="official_id" placeholder="Enter official id" required>
                                        </div>
                                    </div>
                                    <div class="col-xxl-4 col-md-6">
                                        <div>
                                            <label for="email" class="form-label">Email <span class="redastrick">*</span></label>
                                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email Address" required>
                                        </div>
                                    </div>
                                    <div class="col-xxl-4 col-md-6">
                                        <div>
                                            <label for="phone" class="form-label">Contact No.</label>
                                            <input type="number" class="form-control" id="phone" name="phone" placeholder="Enter Contact Number">
                                        </div>
                                    </div>
                                    <div class="col-xxl-2 col-md-6">
                                        <div>
                                            <label for="dob" class="form-label">DoB <span class="redastrick">*</span></label>
                                            <input type="date" class="form-control" id="dob" name="dob" placeholder="Date of Birth" max="{{ date('Y-m-d') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-xxl-2 col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="is_retired" name="is_retired">
                                            <label class="form-check-label" for="is_retired">
                                                is retired officer.
                                            </label>
                                        </div>
                                    </div>
                                    <!--end col-->
                                </div>
                                <div class="align-items-center mt-4" style="text-align: center;">
                                    <button type="reset" class="btn btn-light btn-label previestab"
                                        data-previous="v-pills-bill-info-tab"><i
                                            class="ri-arrow-left-line label-icon align-middle fs-16 me-2"></i>Reset
                                    </button> &nbsp;&nbsp;&nbsp;&nbsp;
                                    <button type="submit"
                                        class="btn btn-success btn-label right ms-auto nexttab nexttab"
                                        data-nexttab="v-pills-payment-tab"><i
                                            class="ri-arrow-right-line label-icon align-middle fs-16 ms-2"></i>Submit</button>
                                </div>
                                <!--end row-->
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                         <div class="card-header">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                                    <h5 class="card-title mb-1 mb-md-0">Officers List</h5>
                                    <h6 class="text-danger small mb-0">Note: [at] replaces @, [dot] replaces "."</h6>
                                </div>
                            </div>
                        <!-- end card header -->
                        <div class="card-body">

                                <div class="table-responsive table-card mt-3 mb-1">
                                    <table class="table  dt-responsive nowrap table-striped align-middle table-bordered" id="customerTable" style="border-collapse: collapse!important;">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="sort">SN</th>
                                                <th class="sort">Official ID</th>
                                                <th class="sort">Name</th>
                                                <th class="sort">Role</th>
                                                <th class="sort">Email</th>
                                                <th class="sort">DoB</th>
                                                <th class="sort">Batch</th>
                                                <th class="sort">Is Retired?</th>
                                                <th class="sort">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="innovationBody" class="list form-check-all">
                                            @foreach($masterOfficerList as $list)
                                            <tr>
                                                <td>{{ $loop->iteration}}</td>
                                                <td>{{$list->offical_id}}</td>
                                                <td>{{ $list->name_en }}  <br> {{ $list->name_hi }}</td>
                                                <td>{{$list->user_role_name}}</td>
                                               <td>{{ str_replace(['@', '.'], ['[at]', '[dot]'], $list->email) }}</td>
                                                <td>{{ date('d-m-Y', strtotime($list->dob)) }}</td>
                                                <td>{{$list->batch}}</td>
                                                <td>{{ $list->is_retired == 1 ? 'YES' : 'NO' }}</td>
                                                <td>Action</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <div class="noresult" style="display: none">
                                        <div class="text-center">
                                            <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                                colors="primary:#121331,secondary:#08a88a"
                                                style="width:75px;height:75px"></lord-icon>
                                            <h5 class="mt-2">Sorry! No Result Found</h5>
                                            <p class="text-muted mb-0">We've searched more than 150+ Records We did not
                                                find any Records for you search.</p>
                                        </div>
                                    </div>
                                </div>


                        </div>
                        <!-- end card -->
                    </div>
                </div>
            </div>
            <!--end col-->
        </div>

    </div>
</div>
@endsection

@section('scripts')

<!-- DataTables CSS -->
<link rel="stylesheet" href="{{ asset('admin-assets/css/jquery.dataTables.min.css')}}">
<link rel="stylesheet" href="{{ asset('admin-assets/css/buttons.dataTables.min.css')}}">

<!-- jQuery and DataTables JS -->

<script src="{{ asset('admin-assets/js/jquery.dataTables.min.js')}}"></script>

<!-- DataTables Buttons -->
<script src="{{ asset('admin-assets/js/dataTables.buttons.min.js')}}"></script>
<script src="{{ asset('admin-assets/js/buttons.html5.min.js')}}"></script>
<script src="{{ asset('admin-assets/js/buttons.print.min.js')}}"></script>

<!-- JSZip for Excel export -->
<script src="{{ asset('admin-assets/js/jszip.min.js')}}"></script>
<!-- Sweet Alerts js -->
<script src="{{ asset('admin-assets/libs/sweetalert2/sweetalert2.min.js')}}"></script>

<script>





$(document).ready(function() {

    $('#customerTable').DataTable({
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excelHtml5',
                text: 'Export to Excel',
                className: 'btn btn-success ml-3',
                exportOptions: {
                    columns: ':visible'
                }
            }
        ],
        responsive: true,
        // pageLength: 10
    });
    // Submit form using AJAX
    $("#userForm").on("submit", function(e) {
        e.preventDefault();

        var isValid = true;
        var errorMessage = "";

        // Validate input and select fields
        $("#userForm input, #userForm select").each(function() {
            if ($(this).is("select")) {
                if ($(this).attr("id") !== "circle_id" && $(this).attr("id") !== "district") {
                    if ($(this).val() === "" || $(this).val() === "Select" || $(this).val() === "Select District") {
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
                    success: function (response) {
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
                    error: function (xhr) {
                        if (xhr.status === 400) {
                            let errors = xhr.responseJSON.errors;
                            let errorText = Object.values(errors).map(error => error[0]).join("\n");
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
});

</script>
@endsection
