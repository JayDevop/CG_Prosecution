@extends($layout)
{{-- @extends('admin.layouts.adminLayout') --}}
{{-- @section('title', 'Dashboard') --}}
@section('styles')
    <style>
        table.dataTable thead>tr>th.sorting:after {
            top: 28% !important;
            content: "▼";
            content: "▼" / "";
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
                            <h4 class="mb-sm-0">अनुसूचित जाति / अनुसूचित जनजाति हेतु संचालित योजनाओं की जानकारी</h4>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title mb-0">अनुसूचित जाति / अनुसूचित जनजाति हेतु संचालित योजनाओं की जानकारी
                                    - सूची</h4>
                            </div>
                            <!-- end card header -->
                            <div class="card-body">
                                {{-- <span class="text-danger" style="font-weight: bold;">नोट : नयी जानकारी दर्ज करने के केवल 24 घंटे के भीतर ही आप दर्ज जानकारी में सुधार कर सकते है |</span> --}}
                                <div class="listjs-table" id="customerList">
                                    <div class="table-responsive table-card mt-3 mb-1">
                                        <table class="table align-middle table table-bordered" id="serviceListTable">
                                            <thead class="table-light text-center">
                                                <tr>
                                                    <th class="sort" data-sort="customer_name">स.क्र.</th>
                                                    <th class="sort" data-sort="email">सिस्टम कोड</th>
                                                    <th class="sort" data-sort="email">वित्तीय वर्ष</th>
                                                    <th class="sort" data-sort="email">विभाग का नाम</th>
                                                    <th class="sort" data-sort="email">योजना का नाम</th>
                                                    <th class="sort" data-sort="phone">योजना का संक्षिप्त विवरण</th>
                                                    <th class="sort" data-sort="date">पात्रता की शर्ते </th>
                                                    <th class="sort" data-sort="date">वित्तीय वर्ष हेतु वित्तीय लक्ष्य
                                                    </th>
                                                    <th class="sort" data-sort="phone">वित्तीय वर्ष हेतु संख्यातम्क लक्ष्य
                                                    </th>
                                                    <th class="sort" data-sort="phone">वित्तीय वर्ष की भौतिक उपलब्धि </th>
                                                    <th class="sort" data-sort="phone">वित्तीय वर्ष की वित्तीय उपलब्धि</th>
                                                    <th class="sort" data-sort="action">रिमार्क</th>
                                                    {{-- <th class="sort" data-sort="action">Action</th> --}}
                                                </tr>
                                            </thead>
                                            <tbody id="innovationBody" class="list form-check-all">
                                                @php
                                                    $isEditable = false;
                                                @endphp
                                                @foreach ($serviceList as $item)
                                                    @php
                                                        $createdTime = \Carbon\Carbon::parse(
                                                            $item->created_datetime,
                                                        )->timezone(config('app.timezone'));
                                                        $isEditable = $createdTime->diffInHours(now()) < 24;
                                                    @endphp
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}</td>
                                                        <td class="text-wrap fw-bold">{{ $item->st_sc_scheme_info_code }}
                                                        </td>
                                                        <td class="text-wrap fw-bold">{{ $item->fin_yr }}</td>
                                                        <td class="text-wrap fw-bold">{{ $item->department_name_hi }}</td>
                                                        <td class="text-wrap">{{ $item->scheme_name_hi }}</td>
                                                        <td class="text-wrap">{{ $item->scheme_details }}</td>
                                                        <td class="text-wrap">{{ $item->eligible_condition }}</td>
                                                        <td class="text-wrap">{{ $item->financial_target }}</td>
                                                        <td class="text-wrap">{{ $item->numeric_target }}</td>
                                                        <td class="text-wrap">{{ $item->physical_achievement }}</td>
                                                        <td class="text-wrap">{{ $item->financial_achievement }}</td>
                                                        <td class="text-wrap">{{ $item->remarks }}</td>
                                                        {{-- <td>
                                                    @if ($isEditable && $item->created_by == session('user_id') && $item->user_level == 6)
                                                    <a href="{{ route('serv.editPopularService', encrypt($item->dep_pop_service_id)) }}" class="btn btn-sm btn-primary"><i class="ri ri-edit-2-line"></i> Edit</a>
                                                    @endif
                                                </td> --}}
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>


                                    </div>

                                </div>
                            </div>
                            <!-- end card -->
                        </div>
                        <!-- end col -->
                    </div>
                    <!-- end col -->
                </div>
                <!-- end row -->

                <!--  Large modal example -->

                <!-- /.modal -->
            </div>
            <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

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
        $('#serviceListTable').DataTable({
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
            // pageLength: 10
        });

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
    </script>
@endsection
