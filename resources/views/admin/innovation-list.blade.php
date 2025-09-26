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
                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">Innovation List</h4>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title mb-0">Innovation List</h4>
                            </div>
                            <!-- end card header -->
                            <div class="card-body">

                                <a href="{{ route('downlaod.innovationAllList', $request_url) }}" class="dt-button btn btn-sm btn-success ml-3">
                                    Full Export to Excel
                                </a>
                                <div class="listjs-table" id="customerList">
                                    {{-- <div class="row g-4 mb-3">
                                    <div class="col-sm">
                                        <div class="d-flex justify-content-sm-end">
                                            <div class="search-box ms-2">
                                                <input type="text" class="form-control search" placeholder="Search...">
                                                <i class="ri-search-line search-icon"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div> --}}
                                    <div class="table-responsive table-card mt-3 mb-1">
                                        <table class="table align-middle table-bordered" id="tbl_innovation_list">
                                            <thead class="table-light text-center">
                                                <tr>
                                                    <th class="sort" data-sort="customer_name" style="width: 10%;">No.
                                                    </th>
                                                    <th class="sort" data-sort="email" style="width: 25%;">Innovation Code
                                                    </th>
                                                    <th class="sort" data-sort="email" style="width: 25%;">Innovation
                                                        Title</th>
                                                    <th class="sort" data-sort="phone" style="width: 15%;">District/Circle</th>
                                                    <th class="sort" data-sort="date" style="width: 15%;">Nodal Dept of
                                                        Innovation</th>
                                                    <th class="sort" data-sort="phone" style="width: 15%;">Videos</th>
                                                    <th class="sort" data-sort="phone" style="width: 15%;">Presentation
                                                    </th>
                                                    <th class="sort" data-sort="phone" style="width: 15%;">Other Documents
                                                    </th>
                                                    <th class="sort" data-sort="action" style="width: 8%;">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="innovationBody" class="list form-check-all">
                                                @foreach ($rsInnovationList as $item)
                                                    <tr>

                                                        <td class="customer_name text-center">{{ $loop->iteration }}</td>
                                                        <td class="customer_name text-wrap fw-bold" name="Innovation_Code">
                                                            {{ $item->innovation_code }}<br>
                                                            {{-- @if ($item->is_old_entry == 'Y')
                                                                <span class="badge badge-label bg-primary"><i
                                                                        class="mdi mdi-circle-medium"></i> Old Entry</span>
                                                            @endif --}}
                                                        </td>
                                                        <td class="customer_name text-wrap" name="Innovation_Title">
                                                            {{ $item->innovation_title_en }}</td>
                                                        <td class="email" name="District">
                                                            @if(!@empty($item->district_name_en)) {{ $item->district_name_en }} District @endif
                                                            @if(!@empty($item->circle_name_en)) {{ $item->circle_name_en }} Circle @endif
                                                        </td>
                                                        <td class="phone" name="Nodal_Officer_for_Innovation">
                                                            {{ $item->department_name_en }}</td>
                                                        @if ($item->video != null)
                                                            <td class="email"><a href="{{ $item->video }}" target="_blank"
                                                                    style="text-decoration: underline;">Open Video URL</a>
                                                            </td>
                                                        @else
                                                            <td class="email">Not Upload</td>
                                                        @endif
                                                        @if ($item->presentation != null)
                                                            <td class="email"><a
                                                                    href="{{ url('file-download/' . base64_encode('Innovation_doc/' . $item->innovation_code . '/' . $item->presentation)) }}"
                                                                    target="_blank"
                                                                    style="text-decoration: underline;">{{ $item->presentation }}<br>({{ $item->presentation_file_size }}
                                                                    KB)</a></td>
                                                        @else
                                                            <td class="email">Not Upload</td>
                                                        @endif
                                                        @if ($item->other_documents != null)
                                                            <td class="email"><a
                                                                    href="{{ url('file-download/' . base64_encode('Innovation_doc/' . $item->innovation_code . '/' . $item->other_documents)) }}"
                                                                    target="_blank"
                                                                    style="text-decoration: underline;">{{ $item->other_documents }}<br>({{ $item->other_documents_file_size }}
                                                                    KB)</a></td>
                                                        @else
                                                            <td class="email">Not Upload</td>
                                                        @endif

                                                        <td>
                                                            <div class="d-flex gap-2">
                                                                <div class="view">
                                                                    <button type="button" class="btn btn-sm btn-success"
                                                                        onclick="showModal('{{ $item->id }}')"><i class="ri-eye-fill align-middle"></i> View</button>
                                                                    <br><br>
                                                                    @if(session('user_level_id') == 3)
                                                                        <a href="{{ route('admin.toggleEditPermission', $item->id) }}"
                                                                        class="btn btn-sm {{ $item->edit_permission != 1 ? 'btn-primary' : 'btn-danger' }}">
                                                                            <i class="ri-edit-2-line align-middle"></i>
                                                                            {{ $item->edit_permission != 1 ? 'Open Edit Permission' : 'Close Edit Permission' }}
                                                                        </a>
                                                                    @elseif($item->edit_permission == 1)
                                                                        <a href="{{ route('admin.editInnovation', $item->id) }}" target="_blank"
                                                                        class="btn btn-sm btn-primary">
                                                                            <i class="ri-edit-2-line align-middle"></i> Edit
                                                                        </a>
                                                                    @endif
                                                                </div>

                                                            </div>
                                                        </td>

                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        <!-- Modal -->
                                        <div class="modal fade bs-example-modal-lg" id="lmsModal" tabindex="-1"
                                            role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" name="myLargeModalLabel">Innovation Details
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div style="display: flex; flex-direction: column; gap: 10px;">
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Innovation Code</div>
                                                                <div class="colon">:</div>
                                                                <div id="Innovation_Code" class="fieldValue"></div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Innovation Title <small>(in
                                                                        English)</small></div>
                                                                <div class="colon">:</div>
                                                                <div id="Innovation_Title_En" class="fieldValue"></div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Innovation Title <small>(in
                                                                        Hindi)</small></div>
                                                                <div class="colon">:</div>
                                                                <div id="Innovation_Title_Hi" class="fieldValue"></div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Innovation Start Date</div>
                                                                <div class="colon">:</div>
                                                                <div id="Innovation_Start_Date" class="fieldValue"></div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Innovation End Date</div>
                                                                <div class="colon">:</div>
                                                                <div id="Innovation_End_Date" class="fieldValue"></div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Innovation Status</div>
                                                                <div class="colon">:</div>
                                                                <div id="Innovation_Status" class="fieldValue"></div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Nodal Officer for
                                                                    Innovation</div>
                                                                <div class="colon">:</div>
                                                                <div id="Nodal_Officer_for_Innovation" class="fieldValue">
                                                                </div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Nodal Officer Designation</div>
                                                                <div class="colon">:</div>
                                                                <div id="Nodal_Officer_Designation" class="fieldValue">
                                                                </div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">District</div>
                                                                <div class="colon">:</div>
                                                                <div id="District" class="fieldValue"></div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Circle</div>
                                                                <div class="colon">:</div>
                                                                <div id="Circle" class="fieldValue"></div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Nodal Dept of Innovation
                                                                </div>
                                                                <div class="colon">:</div>
                                                                <div id="Nodal_Dept_of_Innovation" class="fieldValue">
                                                                </div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Problem Addressed</div>
                                                                <div class="colon">:</div>
                                                                <div id="Problem_Addressed" class="fieldValue"></div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Existing situation before
                                                                    the innovation</div>
                                                                <div class="colon">:</div>
                                                                <div id="Existing_situation_before_the_innovation"
                                                                    class="fieldValue"></div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Innovation Detail</div>
                                                                <div class="colon">:</div>
                                                                <div id="Innovation_Detail" class="fieldValue">
                                                                </div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Business Process
                                                                    Re-engineering or Legal Changes involved
                                                                </div>
                                                                <div class="colon">:</div>
                                                                <div id="Business_Process_Re-engineering_or_Legal_Changes_involved"
                                                                    class="fieldValue"> </div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Details</div>
                                                                <div class="colon">:</div>
                                                                <div id="Legal_Changes_Details" class="fieldValue"></div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Outcomes</div>
                                                                <div class="colon">:</div>
                                                                <div id="Outcomes" class="fieldValue">
                                                                </div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Citizen Centricity</div>
                                                                <div class="colon">:</div>
                                                                <div id="Citizen_Centricity" class="fieldValue"></div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Financial outlay <small>(in
                                                                        lakh)</small></div>
                                                                <div class="colon">:</div>
                                                                <div id="Financial_outlay" class="fieldValue"></div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Cost Saving from the
                                                                    project <small>(in lakh)</small></div>
                                                                <div class="colon">:</div>
                                                                <div id="Cost_Saving_from_the_project" class="fieldValue">
                                                                </div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Lesson Learnt</div>
                                                                <div class="colon">:</div>
                                                                <div id="Lesson_Learnt" class="fieldValue"></div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Replicable</div>
                                                                <div class="colon">:</div>
                                                                <div id="Replicable" class="fieldValue"> </div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Replicable Details <small>(if
                                                                        yes)</small></div>
                                                                <div class="colon">:</div>
                                                                <div id="Replicable_Details_if_yes" class="fieldValue">
                                                                </div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Replication Strategy for
                                                                    state</div>
                                                                <div class="colon">:</div>
                                                                <div id="Replication_Strategy_for_state"
                                                                    class="fieldValue"></div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Any other information
                                                                    relevant to the innovation</div>
                                                                <div class="colon">:</div>
                                                                <div id="Any_other_information_relevant_to_the_innovation"
                                                                    class="fieldValue"></div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Key achievements impact
                                                                </div>
                                                                <div class="colon">:</div>
                                                                <div id="Key_achievements_impact" class="fieldValue">
                                                                </div>
                                                            </div>
                                                            <div style="display: flex; padding: 5px 0;">
                                                                <div class="fieldName">Individual case study
                                                                </div>
                                                                <div class="colon">:</div>
                                                                <div id="Individual_case_study" class="fieldValue"></div>
                                                            </div>
                                                            {{-- <div style="display: flex; padding: 5px 0;">
                                                                        <div class="fieldName">Other Documents</div>
                                                                        <div class="colon">:</div>
                                                                        <div class="fieldValue">
                                                                            <a href="{{ asset('admin-assets/docs/1.pdf')}}"
                                                                                download
                                                                                style="color: #bb8943; text-decoration: none;">compressed.pdf</a>
                                                                        </div>
                                                                    </div> --}}
                                                        </div>
                                                    </div>
                                                    <!-- <div class="modal-footer">
                                                            <a href="javascript:void(0);" class="btn btn-link link-success fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Close</a>
                                                            <button type="button" class="btn btn-primary ">Save changes</button>
                                                            </div> -->
                                                </div>
                                                <!-- /.modal-content -->
                                            </div>
                                            <!-- /.modal-dialog -->
                                        </div>
                                        {{-- <div class="noresult" style="display: none">
                                        <div class="text-center">
                                            <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                                colors="primary:#121331,secondary:#08a88a"
                                                style="width:75px;height:75px"></lord-icon>
                                            <h5 class="mt-2">Sorry! No Result Found</h5>
                                            <p class="text-muted mb-0">We've searched more than 150+ Orders We did not
                                                find any orders for you search.</p>
                                        </div>
                                    </div> --}}
                                    </div>
                                    {{-- <div class="d-flex justify-content-end">
                                    <div class="pagination-wrap hstack gap-2">
                                        <a class="page-item pagination-prev disabled" href="javascrpit:void(0)">
                                            Previous
                                        </a>
                                        <ul class="pagination listjs-pagination mb-0"></ul>
                                        <a class="page-item pagination-next" href="javascrpit:void(0)">
                                            Next
                                        </a>
                                    </div>
                                </div> --}}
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
                        $('#Circle').html(response.innovationData.circle_name_en ?? '-');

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
                    // dom: 'Bfrtip',
                    // buttons: [{
                    //    extend: 'excelHtml5',
                    //    text: 'Export to Excel', // set button name
                    //    title: 'Innovation_List',
                    //    exportOptions: {
                    //        columns: ':visible'
                    //    },
                    //    className: 'btn btn-sm btn-success ml-3' // add your custom classes here
                    //}],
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
