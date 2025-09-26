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
                                <h5 class="card-title mb-0">प्रपत्र - "अ‍" सूची</h5>
                            </div>
                            <div class="card-body">
                                <span class="text-danger" style="font-weight: bold;">नोट : प्रपत्र - "अ" update करने के केवल 24 घंटे के भीतर ही आप दर्ज जानकारी में सुधार कर सकते है |</span>
                                <div class="table-responsive table-card mt-3 mb-1">
                                    <table class="table align-middle table table-bordered" id="tbl_action_list"
                                        style="border-collapse: collapse!important;">
                                        <thead class="table-light text-center">
                                            <tr>
                                                <th class="sort" data-sort="customer_name" style="width: 10%;">स.क्र.</th>
                                                <th class="sort" data-sort="phone" style="width: 15%;">सिस्टम कोड</th>
                                                <th class="sort" data-sort="email" style="width: 25%;">विभाग का नाम
                                                </th>
                                                <th class="sort" data-sort="email" style="width: 25%;"> प्रक्रियात्मक सुधारो का विवरण</th>
                                                <th class="sort" data-sort="phone" style="width: 15%;"> पूर्व प्रचलित प्रक्रिया</th>
                                                <th class="sort" data-sort="date" style="width: 15%;">सुधारो से हुए लाभ
                                                </th>
                                                <th class="sort" data-sort="phone" style="width: 15%;">रिमार्क</th>
                                                 @if(session('department_id'))
                                                <th class="sort" data-sort="phone" style="width: 15%;">सुधार करे</th>
                                                @endif

                                            </tr>
                                        </thead>
                                        <tbody id="innovationBody" class="list form-check-all text-center">
                                            @php
                                                $isEditable = false;
                                            @endphp
                                            @forelse ($actionEntryList as $index => $row)
                                             @php
                                                    $createdTime = \Carbon\Carbon::parse($row->created_datetime)->timezone(config('app.timezone'));
                                                    $isEditable = $createdTime->diffInHours(now()) < 24;
                                                @endphp
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $row->challenge_ltr_a_code }}</td>
                                                    <td>{{ $row->department_name_en }}</td>
                                                    <td>{{ $row->sudhar_vivran }}</td>
                                                    <td>{{ $row->purv_chalit_prakriya }}</td>
                                                    <td>{{ $row->sudhar_se_labh }}</td>
                                                    <td>
                                                        {{ $row->remark }}
                                                    </td>
                                                    @if(session('department_id'))
                                                    <td>
                                                         @if($isEditable && $row->created_by==session('user_id') && $row->user_level==6)
                                                            <br>
                                                            <button class="btn btn-sm btn-primary mt-1 edit-btn"
                                                                data-id="{{ $row->challenge_ltr_a_id }}"
                                                                data-dept="{{ $row->department_name_en }}"
                                                                data-sudhar="{{ $row->sudhar_vivran }}"
                                                                data-purv="{{ $row->purv_chalit_prakriya }}"
                                                                data-labh="{{ $row->sudhar_se_labh }}"
                                                                data-remark="{{ $row->remark }}">
                                                                Edit
                                                            </button>
                                                        @else
                                                        --NA--
                                                        @endif
                                                    </td>
                                                    @endif
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center">No records found.</td>
                                                </tr>
                                            @endforelse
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
                            </div>
                        </div>
                    </div>
                </div>

                <!--end col-->
            </div>
        </div>
        <!-- Edit Modal -->
<div class="modal fade" id="editActionModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editActionForm">
                @csrf
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-header">
                    <h5 class="modal-title">Edit प्रपत्र - "अ"</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row">
                    <div class="col-md-12 mb-3">
                        <label for="edit_sudhar_vivran" class="form-label">प्रक्रियात्मक सुधारो का विवरण</label>
                        <textarea class="form-control" name="sudhar_vivran" id="edit_sudhar_vivran" required></textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="edit_purv_chalit_prakriya" class="form-label">पूर्व प्रचलित प्रक्रिया</label>
                        <textarea class="form-control" name="purv_chalit_prakriya" id="edit_purv_chalit_prakriya" required></textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="edit_sudhar_se_labh" class="form-label">सुधारो से हुए लाभ</label>
                        <textarea class="form-control" name="sudhar_se_labh" id="edit_sudhar_se_labh" required></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="edit_remark" class="form-label">रिमार्क</label>
                        <textarea class="form-control" name="remark" id="edit_remark"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Update</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>

    @endsection

    @section('scripts')
        <script src="{{ asset('admin-assets/lottiefiles/lottie.min.js') }}"></script>
        <script src="{{ asset('admin-assets/libs/list.js/list.min.js') }}"></script>
        <script src="{{ asset('admin-assets/libs/list.pagination.js/list.pagination.min.js') }}"></script>
        <!-- listjs init -->
        <script src="{{ asset('admin-assets/js/pages/listjs.init.js') }}"></script>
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
            $(document).on('click', '.edit-btn', function () {
                $('#edit_id').val($(this).data('id'));
                $('#edit_sudhar_vivran').val($(this).data('sudhar'));
                $('#edit_purv_chalit_prakriya').val($(this).data('purv'));
                $('#edit_sudhar_se_labh').val($(this).data('labh'));
                $('#edit_remark').val($(this).data('remark'));
                $('#editActionModal').modal('show');
            });
            $('#editActionForm').submit(function (e) {
                    e.preventDefault();
                    let formData = $(this).serialize();

                    $.ajax({
                        url: "{{ route('hundred.HundredDaysEntryUpdate') }}", // create this route
                        method: "POST",
                        data: formData,
                        success: function (res) {
                            if (res.status === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Updated',
                                    text: res.message,
                                }).then(() => location.reload());
                            } else {
                                Swal.fire('Error', res.message, 'error');
                            }
                        },
                        error: function (xhr) {
                            Swal.fire('Error', xhr.responseJSON?.message || 'Something went wrong.', 'error');
                        }
                    });
                });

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
                        ordering: true,
                        pageLength: 10,
                        searching: true,
                        language: {
                            emptyTable: "No records available"
                        }
                    });
                }
            });
        </script>
    @endsection
