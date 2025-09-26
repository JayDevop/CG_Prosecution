@extends('admin.layouts.stateDashboardLayout')
@section('title', 'Manage Officers')

@section('styles')
    <style>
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
                            <h4 class="mb-sm-0">RTI/Officer Details List (Edit/Delete)</h4>
                            <div class="page-title-right">
                                <a href="{{ route('admin.rtiOfficerDetails') }}" class="btn btn-secondary">
                                    <i class="ri-arrow-left-line"></i>Add RTI/Officer Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title mb-0">RTI Details</h4>
                            </div>
                            <!-- end card header -->
                            <div class="card-body">
                                <div class="table-responsive table-card mt-3 mb-1">
                                    <table class="table  dt-responsive nowrap table-striped align-middle table-bordered"
                                        id="rptDeptWiseServiceTable" style="border-collapse: collapse!important;">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="sort">SN</th>
                                                <th class="sort">Title (English)</th>
                                                <th class="sort">Title (Hindi)</th>
                                                <th class="sort">RTI/Officer Details File</th>
                                                <th class="sort">Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($images as $index => $img)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $img->title }}</td>
                                                    <td>{{ $img->title_hi }}</td>
                                                    <td class="text-center">
                                                        <a href="{{ route('gallery.show', $img->file_url) }}"
                                                            target="_blank" title="View PDF">
                                                            <i class="fas fa-file-pdf" style="color:red; font-size:32px;"></i>
                                                        </a>
                                                    </td>

                                                    <td>
                                                        <a href="{{ route('gallery.edit', $img->id) }}"
                                                            class="btn btn-sm btn-primary">Edit</a>

                                                        <form action="{{ route('gallery.delete', $img->id) }}"
                                                            method="POST" style="display:inline-block;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger"
                                                                onclick="return confirm('Are you sure you want to delete this image?');">
                                                                Delete
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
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
                // dom: 'Bfrtip',
                // buttons: [
                //     {
                //         extend: 'excelHtml5',
                //         text: 'Export to Excel',
                //         className: 'btn btn-success ml-3',
                //         exportOptions: {
                //             columns: ':visible'
                //         }
                //     }
                // ],
                responsive: true,
                pageLength: 100
            });
        });
    </script>
@endsection
