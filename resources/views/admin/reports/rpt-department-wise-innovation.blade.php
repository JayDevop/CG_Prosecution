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
        background-color: #cf7035!important;
    }
    tbody, td, tfoot, th, thead, tr {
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
                        <h4 class="mb-sm-0">Innovation List </h4>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Innovation List - Department Wise</h4>
                        </div>
                        <!-- end card header -->
                        <div class="card-body">

                                <div class="table-responsive table-card mt-3 mb-1">
                                    <table class="table  dt-responsive nowrap table-striped align-middle table-bordered" id="rptDeptWiseServiceTable" style="border-collapse: collapse!important;">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="sort">SN</th>
                                                <th class="sort">Department Name</th>
                                                <th class="sort">Total Innovation</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                             @php
                                                $count = 0;
                                            @endphp
                                            @foreach($departmentWiseInnovationCountData as $list)
                                            <tr>
                                                <td>{{ $loop->iteration}}</td>
                                                <td>{{ $list->department_name_en}}  ({{ $list->department_name_hi }})</td>
                                                <td class="text-center fw-semibold text-decoration-underline"><a href="{{ route('rpt.innovationAllList', ['department_id' => $list->department_id]) }}">{{$list->total_innovation}}</a></td>
                                                @php
                                                    $count = $list->total_innovation + $count;
                                                @endphp
                                            </tr>
                                            @endforeach
                                        </tbody>
                                         <tfoot>
                                            <tr>
                                                <th colspan="2" class="text-center">Total</th>
                                                <th class="text-center">{{ $count ?? 0 }}</th>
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


<script>

$(document).ready(function() {

    $('#rptDeptWiseServiceTable').DataTable({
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
        pageLength: 100
    });
})





</script>
@endsection
