{{-- @extends('admin.layouts.adminLayout') --}}
@extends($layout)
{{-- @section('title', 'Dashboard') --}}
@section('styles')
    <style>
        #tbl_innovation_list,
        #tbl_innovation_list th,
        #tbl_innovation_list td {
            border: 1px solid #c9c7c7 !important;
            border-collapse: collapse;
        }
    </style>
@endsection


@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <!-- Page Title -->
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">Innovation List</h4>
                        </div>
                    </div>
                </div>

                <!-- Filter Card -->
                <div class="row mb-3">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Filter by Officer Role</h5>
                            </div>
                            <div class="card-body">
                                <form method="GET" action="{{ route('rpt.officerWiseInnovations') }}">
                                    <div class="col-md-4">
                                    <select name="officer_type" class="form-select" onchange="this.form.submit()">
                                        <option value="">All Officer Roles</option>
                                        @foreach ($officerTypes as $type)
                                            <option value="{{ $type->user_role_id }}"
                                                {{ $selectedOfficerType == $type->user_role_id ? 'selected' : '' }}>
                                                {{ $type->user_role_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    </div>
                                </form>
                            </div>
                        </div>
                </div>

                <!-- Table Card -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4 class="card-title mb-0">Innovation List</h4>
                                <!-- Export button placeholder if needed -->
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped align-middle" id="tbl_innovation_list">
                                        <thead class="table-light text-center">
                                            <tr>
                                                <th style="width: 10%;" class="text-center">No.</th>
                                                <th style="width: 25%;">Officer Name</th>
                                                <th style="width: 8%;" class="text-center">Total Innovations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $count = 0; @endphp
                                            @foreach ($officerWiseInnovations as $item)
                                                @php $count += $item->total_innovations; @endphp
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td class="fw-bold text-wrap ">
                                                        {{ $item->name_hi }} ({{ $item->officer_role }})
                                                    </td>
                                                    <td class="fw-bold text-center">
                                                        <a
                                                            href="{{ route('rpt.officerwiseInnovationsById', $item->officer_id) }}">
                                                            {{ $item->total_innovations }}
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="2" class="text-center fw-bold">Total</td>
                                                <td class="fw-bold text-center">{{ $count ?? 0 }}</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

    </div>
@endsection


@section('scripts')
    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
    {{-- <script src="{{ asset('admin-assets/libs/list.js/list.min.js')}}"></script> --}}
    {{-- <script src="{{ asset('admin-assets/libs/list.pagination.js/list.pagination.min.js')}}"></script> --}}
    <!-- listjs init -->
    {{-- <script src="{{ asset('admin-assets/js/pages/listjs.init.js')}}"></script> --}}
    <!-- Sweet Alerts js -->
    <script src="{{ asset('admin-assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>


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

    <script>
        function showModal(innovation_id) {
            $.ajax({
                url: '{{ route('list.getInnovationDetails') }}',
                type: 'POST',
                dataType: "json",
                data: {
                    innovation_id: innovation_id,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status == "success") {

                        $('#Innovation_Code').html(response.innovationData.innovation_code ?? '-');
                        $('#Innovation_Title_En').html(response.innovationData.innovation_title_en ?? '-');
                        $('#Innovation_Title_Hi').html(response.innovationData.innovation_title_hi ?? '-');
                        $('#Innovation_Start_Date').html(response.innovationData.innovation_start_date ?
                            new Date(response.innovationData.innovation_start_date).toLocaleDateString(
                                'en-GB') : '-');
                        $('#Innovation_End_Date').html(response.innovationData.innovation_end_date ? new Date(
                                response.innovationData.innovation_end_date).toLocaleDateString('en-GB') :
                            '-');
                        $('#Innovation_Status').html(response.innovationData.innovation_status === 'C' ?
                            'Completed' : response.innovationData.innovation_status === 'I' ? 'Incomplete' :
                            response.innovationData.innovation_status === 'O' ? 'Ongoing' : '-');
                        $('#Nodal_Officer_for_Innovation').html(response.innovationData.nodal_officer_name ?
                            response.innovationData.nodal_officer_name + ' (' + (response.innovationData
                                .nodal_officer_contact ?? '-') + ')' : '-');
                        $('#Nodal_Officer_Designation').html(response.innovationData
                            .nodal_officer_designation ?? '-');
                        $('#Problem_Addressed').html(response.innovationData.problem_addressed ?? '-');
                        $('#Existing_situation_before_the_innovation').html(response.innovationData
                            .existing_situation ?? '-');
                        $('#Innovation_Detail').html(response.innovationData.innovation_details ?? '-');
                        $('#Business_Process_Re-engineering_or_Legal_Changes_involved').html(response
                            .innovationData.legal_changes === 'Y' ? 'Yes' : 'No');
                        $('#Legal_Changes_Details').html(response.innovationData.legal_changes_details ?? '-');
                        $('#Outcomes').html(response.innovationData.outcomes ?? '-');
                        $('#Citizen_Centricity').html(response.innovationData.citizen_centricity ?? '-');
                        $('#Financial_outlay').html(response.innovationData.financial_outlay ?? '-');
                        $('#Cost_Saving_from_the_project').html(response.innovationData.cost_saving ?? '-');
                        $('#Lesson_Learnt').html(response.innovationData.lesson_learnt ?? '-');
                        $('#Replicable').html(response.innovationData.is_replicable === 'Y' ? 'Yes' : 'No');
                        $('#Replicable_Details_if_yes').html(response.innovationData.replicable_details ?? '-');
                        $('#Replication_Strategy_for_state').html(response.innovationData
                            .replication_strategy ?? '-');
                        $('#Any_other_information_relevant_to_the_innovation').html(response.innovationData
                            .other_info_details ?? '-');
                        $('#Key_achievements_impact').html(response.innovationData.key_achievements ?? '-');
                        $('#Individual_case_study').html(response.innovationData.individual_case_study ?? '-');
                        $('#Nodal_Dept_of_Innovation').html(response.innovationData.department_name_en ?? '-');
                        $('#District').html(response.innovationData.district_name_en ?? '-');

                        $("#lmsModal").modal('show');
                    }
                },
                error: function(xhr) {
                    alert('Error: ' + xhr.responseText);
                }
            });
        }


        $(document).ready(function() {
            let hasRows = $('#tbl_innovation_list tbody tr').length > 0 &&
                $('#tbl_innovation_list tbody td[colspan]').length === 0;

            if (hasRows) {
                $('#tbl_innovation_list').DataTable({
                    responsive: true,
                    ordering: true,
                    pageLength: 10,
                    searching: true,
                    dom: 'Bfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        text: 'Export to Excel', // set button name
                        title: 'Innovation_List',
                        exportOptions: {
                            columns: ':visible'
                        },
                        className: 'btn btn-sm btn-success ml-3' // add your custom classes here
                    }],
                    language: {
                        emptyTable: "No records available"
                    }
                });

            } else {
                $('.noresult').show();
            }

        });
    </script>
@endsection
