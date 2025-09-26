@extends('admin.layouts.stateDashboardLayout')
{{-- @section('title', 'Dashboard') --}}
@section('styles')

@endsection

@section('scripts')
<script src="{{ asset('admin-assets/libs/list.js/list.min.js')}}"></script>
<script src="{{ asset('admin-assets/libs/list.pagination.js/list.pagination.min.js')}}"></script>
<!-- listjs init -->
<script src="{{ asset('admin-assets/js/pages/listjs.init.js')}}"></script>
<!-- Sweet Alerts js -->
<script src="{{ asset('admin-assets/libs/sweetalert2/sweetalert2.min.js')}}"></script>

@endsection


@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Innovation Reports</h4>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Innovation Report</h4>
                        </div>
                        <!-- end card header -->
                        <div class="card-body">
                            <div class="listjs-table" id="customerList">
                                <div class="row g-4 mb-3">
                                    <div class="col-sm">
                                        <div class="d-flex justify-content-sm-end">
                                            <div class="search-box ms-2">
                                                <input type="text" class="form-control search" placeholder="Search...">
                                                <i class="ri-search-line search-icon"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive table-card mt-3 mb-1">
                                    <table class="table table-bordered dt-responsive nowrap table-striped align-middle" id="customerTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="sort" data-sort="customer_name" style="width: 10%;">No.</th>
                                                <th class="sort" data-sort="email" style="width: 25%;">Innovation Title</th>
                                                <th class="sort" data-sort="phone" style="width: 15%;">District</th>
                                                <th class="sort" data-sort="date" style="width: 15%;">Nodal Dept of Innovation</th>
                                                <th class="sort" data-sort="phone" style="width: 15%;">Videos</th>
                                                <th class="sort" data-sort="phone" style="width: 15%;">Presentation</th>
                                                <th class="sort" data-sort="phone" style="width: 15%;">Other Documents</th>
                                                <th class="sort" data-sort="action" style="width: 8%;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="innovationBody" class="list form-check-all">
                                            @foreach($data_array as $index => $item)
                                            <tr>
                                                <td class="id" style="display:none;"><a href="javascript:void(0);"
                                                        class="fw-medium link-primary">#VZ2101</a></td>
                                                <td class="customer_name">{{ $index + 1 }}</td>
                                                <td class="customer_name text-wrap" name="Innovation_Title">{{ $item['Innovation_Title'] }}</td>
                                                <td class="email" name="District">{{ $item['District'] }}</td>
                                                <td class="phone" name="Nodal_Officer_for_Innovation">{{ $item['Nodal_Officer_for_Innovation'] }}</td>
                                                <td class="email"><a href="#" style="text-decoration: underline;">Link
                                                        Url</a></td>
                                                <td class="email"><a href="#" style="text-decoration: underline;">Link
                                                        Url</a></td>
                                                <td class="email"><a href="#" style="text-decoration: underline;">Link
                                                        Url</a></td>
                                                <td>
                                                    <div class="d-flex gap-2">
                                                        <div class="edit">
                                                            <button class="btn btn-sm btn-success edit-item-btn"
                                                                data-bs-toggle="modal"
                                                                data-bs-target=".row_modal-{{ $index }}">View</button>
                                                        </div>
                                                        <!-- <div class="remove">
                                              <button class="btn btn-sm btn-danger remove-item-btn" data-bs-toggle="modal" data-bs-target="#deleteRecordModal">Remove</button>
                                              </div> -->
                                                    </div>
                                                </td>
                                                {{-- modal --}}
                                                <div class="modal fade bs-example-modal-lg row_modal-{{ $index }}" tabindex="-1" role="dialog"
                                                    aria-labelledby="myLargeModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" name="myLargeModalLabel">Record
                                                                    Details</h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div
                                                                    style="display: flex; flex-direction: column; gap: 10px;">
                                                                    <div style="display: flex; padding: 5px 0;">
                                                                        <div class="fieldName">Innovation Title</div>
                                                                        <div class="colon">:</div>
                                                                        <div name="Innovation_Title" class="fieldValue">{{ $item['Innovation_Title'] }}</div>
                                                                    </div>
                                                                    <div style="display: flex; padding: 5px 0;">
                                                                        <div class="fieldName">Nodal Officer for
                                                                            Innovation</div>
                                                                        <div class="colon">:</div>
                                                                        <div name="Nodal_Officer_for_Innovation"
                                                                            class="fieldValue">{{ $item['Nodal_Officer_for_Innovation'] }}</div>
                                                                    </div>
                                                                    <div style="display: flex; padding: 5px 0;">
                                                                        <div class="fieldName">District</div>
                                                                        <div class="colon">:</div>
                                                                        <div name="District" class="fieldValue">{{ $item['District'] }}</div>
                                                                    </div>
                                                                    <div style="display: flex; padding: 5px 0;">
                                                                        <div class="fieldName">Nodal Dept of Innovation
                                                                        </div>
                                                                        <div class="colon">:</div>
                                                                        <div name="Nodal_Dept_of_Innovation"
                                                                            class="fieldValue">{{ $item['Nodal_Dept_of_Innovation'] }}</div>
                                                                    </div>
                                                                    <div style="display: flex; padding: 5px 0;">
                                                                        <div class="fieldName">Problem Addressed</div>
                                                                        <div class="colon">:</div>
                                                                        <div name="Problem_Addressed"
                                                                            class="fieldValue">{{ $item['Problem_Addressed'] }}</div>
                                                                    </div>
                                                                    <div style="display: flex; padding: 5px 0;">
                                                                        <div class="fieldName">Existing situation before
                                                                            the innovation</div>
                                                                        <div class="colon">:</div>
                                                                        <div name="Existing_situation_before_the_innovation"
                                                                            class="fieldValue">{{ $item['Existing_situation_before_the_innovation'] }}</div>
                                                                    </div>
                                                                    <div style="display: flex; padding: 5px 0;">
                                                                        <div class="fieldName">Innovation Detail</div>
                                                                        <div class="colon">:</div>
                                                                        <div name="Innovation_Detail"
                                                                            class="fieldValue">{{ $item['Innovation_Detail'] }}
                                                                        </div>
                                                                    </div>
                                                                    <div style="display: flex; padding: 5px 0;">
                                                                        <div class="fieldName">Business Process
                                                                            Re-engineering or Legal Changes involved
                                                                        </div>
                                                                        <div class="colon">:</div>
                                                                        <div name="Business_Process_Re-engineering_or_Legal_Changes_involved"
                                                                            class="fieldValue"> {{ $item['Business_Process_Re-engineering_or_Legal_Changes_involved'] }} </div>
                                                                    </div>
                                                                    <div style="display: flex; padding: 5px 0;">
                                                                        <div class="fieldName">Details</div>
                                                                        <div class="colon">:</div>
                                                                        <div name="Details" class="fieldValue">{{ $item['Details'] }}</div>
                                                                    </div>
                                                                    <div style="display: flex; padding: 5px 0;">
                                                                        <div class="fieldName">Outcomes</div>
                                                                        <div class="colon">:</div>
                                                                        <div name="Outcomes" class="fieldValue">{{ $item['Outcomes'] }}
                                                                        </div>
                                                                    </div>
                                                                    <div style="display: flex; padding: 5px 0;">
                                                                        <div class="fieldName">Citizen Centricity</div>
                                                                        <div class="colon">:</div>
                                                                        <div name="Citizen_Centricity"
                                                                            class="fieldValue">{{ $item['Citizen_Centricity'] }}</div>
                                                                    </div>
                                                                    <div style="display: flex; padding: 5px 0;">
                                                                        <div class="fieldName">Financial outlay</div>
                                                                        <div class="colon">:</div>
                                                                        <div name="Financial_outlay" class="fieldValue">{{ $item['Financial_outlay'] }}</div>
                                                                    </div>
                                                                    <div style="display: flex; padding: 5px 0;">
                                                                        <div class="fieldName">Cost Saving from the
                                                                            project</div>
                                                                        <div class="colon">:</div>
                                                                        <div name="Cost_Saving_from_the_project"
                                                                            class="fieldValue">{{ $item['Cost_Saving_from_the_project'] }}</div>
                                                                    </div>
                                                                    <div style="display: flex; padding: 5px 0;">
                                                                        <div class="fieldName">Lesson Learnt</div>
                                                                        <div class="colon">:</div>
                                                                        <div name="Lesson_Learnt" class="fieldValue">{{ $item['Lesson_Learnt'] }}</div>
                                                                    </div>
                                                                    <div style="display: flex; padding: 5px 0;">
                                                                        <div class="fieldName">Replicable</div>
                                                                        <div class="colon">:</div>
                                                                        <div name="Replicable" class="fieldValue"> {{ $item['Replicable'] }}</div>
                                                                    </div>
                                                                    <div style="display: flex; padding: 5px 0;">
                                                                        <div class="fieldName">Replicable Details if yes
                                                                        </div>
                                                                        <div class="colon">:</div>
                                                                        <div name="Replicable_Details_if_yes"
                                                                            class="fieldValue">{{ $item['Replicable_Details_if_yes'] }}
                                                                        </div>
                                                                    </div>
                                                                    <div style="display: flex; padding: 5px 0;">
                                                                        <div class="fieldName">Replication Strategy for
                                                                            state</div>
                                                                        <div class="colon">:</div>
                                                                        <div name="Replication_Strategy_for_state"
                                                                            class="fieldValue">{{ $item['Replication_Strategy_for_state'] }}</div>
                                                                    </div>
                                                                    <div style="display: flex; padding: 5px 0;">
                                                                        <div class="fieldName">Any other information
                                                                            relevant to the innovation</div>
                                                                        <div class="colon">:</div>
                                                                        <div name="Any_other_information_relevant_to_the_innovation"
                                                                            class="fieldValue"> {{ $item['Any_other_information_relevant_to_the_innovation'] }} </div>
                                                                    </div>
                                                                    <div style="display: flex; padding: 5px 0;">
                                                                        <div class="fieldName">Key achievements impact
                                                                        </div>
                                                                        <div class="colon">:</div>
                                                                        <div name="Key_achievements_impact"
                                                                            class="fieldValue">{{ $item['Key_achievements_impact'] }}</div>
                                                                    </div>
                                                                    <div style="display: flex; padding: 5px 0;">
                                                                        <div class="fieldName">Individual case study
                                                                        </div>
                                                                        <div class="colon">:</div>
                                                                        <div name="Individual_case_study"
                                                                            class="fieldValue">{{ $item['Individual_case_study'] }}</div>
                                                                    </div>
                                                                    <div style="display: flex; padding: 5px 0;">
                                                                        <div class="fieldName">Other Documents</div>
                                                                        <div class="colon">:</div>
                                                                        <div class="fieldValue">
                                                                            <a href="{{ asset('admin-assets/docs/1.pdf')}}"
                                                                                download
                                                                                style="color: #bb8943; text-decoration: none;">compressed.pdf</a>
                                                                        </div>
                                                                    </div>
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
                                            <p class="text-muted mb-0">We've searched more than 150+ Orders We did not
                                                find any orders for you search.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <div class="pagination-wrap hstack gap-2">
                                        <a class="page-item pagination-prev disabled" href="javascrpit:void(0)">
                                            Previous
                                        </a>
                                        <ul class="pagination listjs-pagination mb-0"></ul>
                                        <a class="page-item pagination-next" href="javascrpit:void(0)">
                                            Next
                                        </a>
                                    </div>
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
