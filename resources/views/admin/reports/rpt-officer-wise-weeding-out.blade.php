{{-- @extends('admin.layouts.adminLayout') --}}
@extends($layout)
{{-- @section('title', 'Dashboard') --}}
@section('styles')
    <style>
        #tbl_weeding_list,
        #tbl_weeding_list th,
        #tbl_weeding_list td {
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
                            <h4 class="mb-sm-0">Weeding out of record</h4>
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
                                <form method="GET" action="{{ route('rpt.officerWiseWeedingOutRpr') }}">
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
                                <h4 class="card-title mb-0">Weeding out of record Detail List</h4>
                                <!-- Export button placeholder if needed -->
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped align-middle" id="tbl_weeding_list">
                                        <thead class="table-light text-center">
                                            <tr>
                                                <th style="width: 10%;" class="text-center">No.</th>
                                                <th style="width: 25%;">Officer Name</th>
                                                <th style="width: 8%;" class="text-center">Total Weeding out of record </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $count = 0; @endphp
                                            @foreach ($officerWiseWeeding as $item)
                                                @php $count += $item->total_weedingOut; @endphp
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td class="fw-bold text-wrap ">
                                                        {{ $item->name_hi }} ({{ $item->officer_role }})
                                                    </td>
                                                    <td class="fw-bold text-center">
                                                        <a
                                                            href="{{ route('rpt.officerwiseWeedingOutById', $item->officer_id) }}">
                                                            {{-- pending chnage route according to weeding out --}}
                                                            {{ $item->total_weedingOut }}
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



        $(document).ready(function() {
            let hasRows = $('#tbl_weeding_list tbody tr').length > 0 &&
                $('#tbl_weeding_list tbody td[colspan]').length === 0;

            if (hasRows) {
                $('#tbl_weeding_list').DataTable({
                    responsive: true,
                    ordering: true,
                    pageLength: 10,
                    searching: true,
                    dom: 'Bfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        text: 'Export to Excel', // set button name
                        title: 'Weeding_List',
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
