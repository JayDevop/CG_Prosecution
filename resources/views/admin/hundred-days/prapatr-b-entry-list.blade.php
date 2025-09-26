{{-- @extends('admin.layouts.adminLayout') --}}
@extends($layout)
{{-- @section('title', 'Dashboard') --}}
@section('styles')
    <style>
        .h2_head {
            margin-top: 20px;
            font-weight: 700;
            font-size: 20px;
            color: #12285f;
        }

        .table-light {
            /* --vz-table-color: #000;
                        --vz-table-bg: #d3e9ff; */
            2 --vz-table-color: #ffffff;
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
                <style>
                    .redastrick {
                        color: red;
                    }

                    #infoDiv,
                    #infoDiv1,
                    #infoDiv2,
                    #infoDiv3 {
                        display: none;
                    }

                    .content-div {
                        display: none;
                    }

                    #myDiv {
                        display: none;
                    }
                </style>
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- Display Validation Errors --}}
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">प्रपत्र - "ब" सूची</h5>
                            </div>
                            <span class="text-danger" style="font-weight: bold;">&nbsp;&nbsp;&nbsp;नोट : प्रपत्र - "ब" update करने के केवल 24 घंटे के भीतर ही आप दर्ज जानकारी में सुधार कर सकते है |</span>
                            <div class="card-body">
                                <a href="{{ route('hundred.exportPrapatraBExcel') }}" class="dt-button btn btn-sm btn-success ml-3">
                                    Export to Excel
                                </a>

                                <div class="table-responsive table-card mt-3 mb-1">
                                    <table class="table align-middle table table-bordered tbl_action_list"
                                        id="tbl_action_list" style="border-collapse: collapse!important;">
                                        <thead class="table-light text-center">
                                            <tr>
                                                <th>स.क्र.</th>
                                                <th>सिस्टम कोड</th>
                                                <th>विभाग का नाम</th>
                                                <th>प्राथमिक पहल</th>
                                                <th>उद्देश्य</th>
                                                <th>रिमार्क</th>
                                                <th>विस्तृत विवरण </th>
                                                <th>दर्ज दिनांक</th>
                                                @if(session('department_id'))
                                                <th>सुधार</th>
                                                @endif

                                            </tr>
                                        </thead>
                                        <tbody class="text-center">
                                            @forelse ($actionEntryList as $index => $entry)
                                                @php
                                                    $createdTime = \Carbon\Carbon::parse(
                                                        $entry->created_datetime,
                                                    )->timezone(config('app.timezone'));
                                                    $isEditable = $createdTime->diffInHours(now()) < 24;
                                                @endphp
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $entry->challenge_ltr_b_code }}</td>
                                                    <td>{{ $entry->department_name_en ?? 'N/A' }}</td>
                                                    <td>{{ $entry->prathmik_pahal }}</td>
                                                    <td>{{ $entry->udeshya }}</td>
                                                    <td>{{ $entry->remark }}</td>
                                                    <td>
                                                        <table class="table table-bordered mb-0 tbl_action_list">
                                                            <thead class="text-center"
                                                                style="background-color: #e9ebf0 !important;">
                                                                <tr>
                                                                    <th>पहल हेतु प्रक्रिया</th>
                                                                    <th>प्रक्रिया हेतु समय-सीमा</th>
                                                                    <th>अधिकारी का नाम</th>
                                                                    <th>अधिकारी का पद</th>
                                                                    <th>अधिकारी का मोबाईल न.</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="text-center">
                                                                 {{-- {{ dd($activities) }} --}}
                                                                @forelse($activities[$entry->challenge_ltr_b_id] ?? [] as $act)

                                                                    <tr>
                                                                        <td>{{ $act->pahal_hetu_prakriya }}</td>
                                                                        <td>{{ $act->prakriya_hetu_time_limit }}</td>
                                                                        <td>{{ $act->officer_name }}</td>
                                                                        <td>{{ $act->officer_designation }}</td>
                                                                        <td>{{ $act->officer_mobile }}</td>
                                                                    </tr>
                                                                @empty
                                                                    <tr>
                                                                        <td colspan="5">No linked activities</td>
                                                                    </tr>
                                                                @endforelse
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                    <td>{{ \Carbon\Carbon::parse($entry->created_datetime)->format('d-m-Y H:i') }}
                                                    </td>
                                                     @if(session('department_id'))
                                                      <td>
                                                         @if($isEditable && $entry->created_by==session('user_id') && $entry->user_level==6)
                                                            <a href="{{ route('hundred.prapatraBEdit', $entry->challenge_ltr_b_id) }}" class="btn btn-sm btn-primary">Edit</a>
                                                        @endif
                                                    </td>
                                                     @endif

                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="12" class="text-center">No records found.</td>
                                                </tr>
                                            @endforelse


                                        </tbody>

                                    </table>
                                    <!-- Modal -->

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
                            </div>
                        </div>
                    </div>
                </div>

                <!--end col-->
            </div>
        </div>
        <!-- Edit Modal -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <form method="POST" id="editForm" action="{{ url('update-prapatra-b-entry') }}">
                    @csrf
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel">Edit Entry</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body row g-3">
                            <div class="col-md-6">
                                <label class="form-label">System Code</label>
                                <input type="text" name="challenge_ltr_b_code" id="edit_code" class="form-control"
                                    readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Department Name</label>
                                <input type="text" name="department_name_en" id="edit_dept" class="form-control"
                                    readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">प्राथमिक पहल</label>
                                <input type="text" name="prathmik_pahal" id="edit_pahal" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">उद्देश्य</label>
                                <input type="text" name="udeshya" id="edit_udeshya" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label">रिमार्क</label>
                                <textarea name="remark" id="edit_remark" rows="3" class="form-control"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success">Update</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    @endsection

    @section('scripts')
        <script src="{{ asset('admin-assets/lottiefiles/lottie.min.js') }}"></script>
        <!-- Sweet Alerts js -->
        <script src="{{ asset('admin-assets/js/sweetalert2.js') }}"></script>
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
            lottie.loadAnimation({
                container: document.getElementById('lottie-loader'), // the dom element
                renderer: 'svg', // recommended: 'svg' or 'canvas'
                loop: true,
                autoplay: true,
                path: '{{ asset('admin-assets/lottiefiles/desktop_loader.json') }}' // path to your animation JSON file
            });

            $(document).ready(function() {
                let hasRows = $('#tbl_action_list tbody tr').length > 0 &&
                    $('#tbl_action_list tbody td[colspan]').length === 0;

                if (hasRows) {
                    $('#tbl_action_list').DataTable({
                       // dom: 'Bfrtip',
                        // buttons: [{
                        //     extend: 'excelHtml5',
                        //     text: 'Export to Excel',
                        //     title: '100 Days Challenge - Prapatra B List',
                        //     className: 'btn btn-success ml-3',
                        //     exportOptions: {
                        //         columns: ':visible',
                        //         format: {
                        //             body: function(data, row, column, node) {
                        //                 if ($(node).find('table').length) {
                        //                     let flatText = '';
                        //                     $(node).find('tbody tr').each(function() {
                        //                         let rowText = '';
                        //                         $(this).find('td').each(function() {
                        //                             rowText += $(this).text()
                        //                                 .trim() + ' | ';
                        //                         });
                        //                         rowText = rowText.slice(0, -
                        //                             3); // remove last " | "
                        //                         flatText += rowText +
                        //                             '\r\n'; // Excel-compatible line break
                        //                     });
                        //                     return flatText.trim();
                        //                 }
                        //                 return $(node).text().trim();
                        //             }
                        //         }
                        //     },
                        //     customize: function(xlsx) {
                        //         var sheet = xlsx.xl.worksheets['sheet1.xml'];
                        //         $('row c[r]', sheet).attr('s', '55'); // wrap text style
                        //     }
                        // }],
                        responsive: true,
                        ordering: true,
                        pageLength: 10,
                        searching: true,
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
