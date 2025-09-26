@extends('admin.layouts.stateDashboardLayout')
{{-- @section('title', 'Dashboard') --}}
@section('styles')

@endsection


@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">उपयोगकर्ता पंजीयन रिपोर्ट</h4>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">उपयोगकर्ता पंजीयन रिपोर्ट </h4>
                        </div>
                        <!-- end card header -->
                        <div class="card-body">
                            <div class="listjs-table" id="customerList">
                                <div class="table-responsive table-card mt-3 mb-1">
                                    <table class="table align-middle table table-bordered" id="customerTable">
                                        <thead class="table-light text-center">
                                            <tr>
                                                <th class="sort" data-sort="customer_name" style="width: 10%;">S.No.</th>
                                                <th class="sort" data-sort="email" style="width: 25%;">Total Registered Users</th>
                                                <th class="sort" data-sort="phone" style="width: 20%;">Users Who Changed Their Password</th>
                                                <th class="sort" data-sort="date" style="width: 20%;">Users Who Logged In for the First Time</th>
                                                <th class="sort" data-sort="phone" style="width: 15%;">Users Who Completed Profile Registration</th>
                                            </tr>
                                        </thead>
                                        <tbody id="innovationBody" class="list form-check-all">
                                            @foreach($rsRegList as $item)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td class="text-wrap text-center">
                                                    <a href="{{ route('admin.user-registration-details', ['type' => 'total_users']) }}">
                                                        {{ $item->total_users }}
                                                    </a>
                                                </td>
                                                <td class="text-wrap text-center">
                                                    <a href="{{ route('admin.user-registration-details', ['type' => 'password_changed']) }}">
                                                        {{ $item->password_changed_count }}
                                                    </a>
                                                </td>
                                                <td class="text-wrap text-center">
                                                    <a href="{{ route('admin.user-registration-details', ['type' => 'first_login']) }}">
                                                        {{ $item->first_login_done_count }}
                                                    </a>
                                                </td>
                                                <td class="text-wrap text-center">
                                                    <a href="{{ route('admin.user-registration-details', ['type' => 'profile_completed']) }}">
                                                        {{ $item->profile_completed_count }}
                                                    </a>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <!-- Modal -->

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
    $(document).ready(function () {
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
    });
</script>
@endsection
