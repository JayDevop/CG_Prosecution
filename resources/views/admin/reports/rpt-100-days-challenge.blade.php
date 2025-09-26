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


        .table-light {
            /* --vz-table-color: #000;
        --vz-table-bg: #d3e9ff; */
            --vz-table-color: #ffffff;
            --vz-table-bg: #12285f;
        }

        .text-bg-primary {
            color: #fff !important;
            background-color: #cf7035 !important;
        }

        tbody,
        td,
        tfoot,
        th,
        thead,
        tr {
            border-color: inherit;
            border-style: solid;
            border-width: 0;
            border-color: #cfd4e1;
            /* text-align: center; */
        }
         .bg-custom-red {
        background-color: #FF0000 !important;
        color: #FFFFFF !important;
        }

        .bg-custom-green {
            background-color: #00A000 !important;
            color: #FFFFFF !important;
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
                            <h4 class="mb-sm-0">100 Days Challenge</h4>
                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title mb-0">Department Wise Letter </h4>
                            </div>
                            <!-- end card header -->
                            <div class="card-body">
                                <a href="{{ route('export.100.days') }}" class="btn btn-success mb-3">
                                <i class="bi bi-file-earmark-excel"></i> Export to Excel
                                </a>
                                <div class="table-responsive table-card mt-3 mb-1">
                                    <table class="table  dt-responsive nowrap table-striped align-middle table-bordered"
                                        id="rptDeptWiseServiceTables" style="border-collapse: collapse!important;">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="sort">SN</th>
                                                <th class="sort">Department Name</th>
                                                <th class="sort">Number Of Letter A</th>
                                                <th class="sort">Number Of Letter B</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $department100DaysChallenge = $department100DaysChallenge ?? [];
                                                $totalChallengeLtrA = 0;
                                                $totalChallengeLtrB = 0;
                                            @endphp
                                            @foreach ($department100DaysChallenge as $list)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $list->department_name_en }} ({{ $list->department_name_hi }})
                                                    </td>

                                                    <td
                                                       {{-- class="text-center fw-semibold text-decoration-underline {{ $list->total_challenge_ltr_a > 0 ? 'bg-custom-green' : 'bg-custom-red' }}"> --}}
                                                        class="text-center fw-semibold text-decoration-underline">
                                                        <a href="{{ route('rpt.letterA_Detail', ['dept_id' => $list->department_id]) }}"
                                                            class="d-block">
                                                            {{ $list->total_challenge_ltr_a }}
                                                        </a>
                                                    </td>

                                                    <td
                                                        {{-- class="text-center fw-semibold text-decoration-underline {{ $list->total_challenge_ltr_b > 0 ? 'bg-custom-green' : 'bg-custom-red' }}"> --}}
                                                        class="text-center fw-semibold text-decoration-underline">
                                                        <a href="{{ route('rpt.letterB_Detail', ['dept_id' => $list->department_id]) }}"
                                                            class="d-block">
                                                            {{ $list->total_challenge_ltr_b }}
                                                        </a>
                                                    </td>
                                                </tr>
                                                @php
                                                    $totalChallengeLtrA += $list->total_challenge_ltr_a;
                                                    $totalChallengeLtrB += $list->total_challenge_ltr_b;
                                                @endphp
                                            @endforeach

                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="2" class="text-end fw-semibold">Total</td>
                                                <td class="text-center fw-semibold">{{ $totalChallengeLtrA ?? 0 }}</td>
                                                <td class="text-center fw-semibold">{{ $totalChallengeLtrB ?? 0 }}</td>
                                            </tr>
                                        </tfoot>
                                    </table>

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
    <link rel="stylesheet" href="{{ asset('admin-assets/css/jquery.dataTables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/css/buttons.dataTables.min.css') }}">

    <!-- jQuery and DataTables JS -->

    <script src="{{ asset('admin-assets/js/jquery.dataTables.min.js') }}"></script>

    <!-- DataTables Buttons -->
    <script src="{{ asset('admin-assets/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('admin-assets/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('admin-assets/js/buttons.print.min.js') }}"></script>

    <!-- JSZip for Excel export -->
    <script src="{{ asset('admin-assets/js/jszip.min.js') }}"></script>
    <!-- Sweet Alerts js -->
    <script src="{{ asset('admin-assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>

    <script>
        $(document).ready(function() {

            $('#rptDeptWiseServiceTable').DataTable({
                dom: 'Bfrtip',
                buttons: [{
                    extend: 'excelHtml5',
                    text: 'Export to Excel',
                    className: 'btn btn-success ml-3',
                    exportOptions: {
                        columns: ':visible'
                    }
                }],
                responsive: true,
                pageLength: 100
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
        });
    </script>
@endsection
