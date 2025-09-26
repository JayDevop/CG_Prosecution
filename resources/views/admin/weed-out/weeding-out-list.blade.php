@extends($layout)
{{-- @extends('admin.layouts.adminLayout') --}}
{{-- @section('title', 'Dashboard') --}}
@section('styles')
<style>
    table.dataTable thead>tr>th.sorting:after {
        top: 28%!important;
        content: "▼";
        content: "▼" / "";
    }

    #serviceListTable,
    #serviceListTable th,
    #serviceListTable td {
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
                        <h4 class="mb-sm-0">Weeding out of record</h4>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Weeding out of record Detail List @if(!empty($byRole)) (By {{ $byRole }}) @endif </h4>
                        </div>
                        <!-- end card header -->
                        <div class="card-body">
                            @if(session('user_level_id')>3)
                            <span class="text-danger" style="font-weight: bold;">नोट : नयी जानकारी दर्ज करने के केवल 24 घंटे के भीतर ही आप दर्ज जानकारी में सुधार कर सकते है |</span>
                            @endif
                            <div class="listjs-table" id="customerList">
                                <div class="table-responsive table-card mt-3 mb-1">
                                    <table class="table align-middle table table-bordered" id="serviceListTable">
                                        <thead class="table-light text-center">
                                            <tr>
                                                <th class="sort" data-sort="customer_name">स.क्र.</th>
                                                @if(session('user_level_id') == '6' || session('user_level_id') < '4')
                                                    <th class="sort" data-sort="email">विभाग का नाम</th>
                                                @endif
                                                @if(session('user_level_id') == '5'  || session('user_level_id') < '4' )
                                                    <th class="sort" data-sort="email">जिले का नाम</th>
                                                @endif
                                                <th class="sort" data-sort="email">दिनांक तक</th>
                                                <th class="sort" data-sort="phone">शाखा का नाम </th>
                                                <th class="sort" data-sort="date">छंटाई की गई फाइलों/दस्तावेजों की संख्या </th>
                                                <th class="sort" data-sort="date">निराकृत किए गये फाइलों/दस्तावेजों की मात्रा </th>
                                                <th class="sort" data-sort="phone">छंटाई/निपटान के फलस्वरूप खाली हुई जगह</th>
                                                @if(session('user_level_id')>3) <!-- for circle, district and dept -->
                                                    <th class="sort" data-sort="action">Action</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody id="innovationBody" class="list form-check-all">
                                            @php
                                                $isEditable = false;
                                            @endphp
                                            @foreach($serviceList as $item)
                                                @php
                                                    $createdTime = \Carbon\Carbon::parse($item->created_datetime)->timezone(config('app.timezone'));
                                                    $isEditable = $createdTime->diffInHours(now()) < 24;
                                                @endphp
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>

                                                @if(session('user_level_id') == '6' || session('user_level_id') < '4')
                                                    <td class="text-wrap fw-bold">{{ $item->department_name_hi ?? '-' }}</td>
                                                @endif
                                                @if(session('user_level_id') == '5'  || session('user_level_id') < '4' )
                                                    <td class="text-wrap fw-bold">{{ $item->district_name_hi ?? '-' }}</td>
                                                @endif

                                                {{-- <td class="text-wrap fw-bold">{{ $item->lab_id }}</td> --}}
                                                <td>{{ $item->upto_date ? date('d-m-Y', strtotime($item->upto_date)) : '-' }}</td>

                                                <td class="text-wrap">{{ $item->division_name }}</td>
                                                <td class="text-wrap">{{ $item->file_count }}</td>
                                                <td class="text-wrap">{{ $item->scrap_quantity }}</td>
                                                <td class="text-wrap">{{ $item->space_cleared }}</td>

                                                @if(session('user_level_id')>3)
                                                <td>
                                                    @if(($isEditable && $item->created_by==session('user_id') && ($item->user_level==6 || $item->user_level==5)))
                                                    <a href="{{ route('weed.editWeedingOut', encrypt($item->dept_weed_out_id )) }}" class="btn btn-sm btn-primary"><i class="ri ri-edit-2-line"></i> Edit</a>
                                                    @endif
                                                </td>
                                                @endif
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
    $('#serviceListTable').DataTable({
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

</script>
@endsection
