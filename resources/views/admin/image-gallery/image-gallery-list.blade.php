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
                            <h4 class="mb-sm-0">Image Gallery List (Edit/Delete)</h4>
                            <div class="page-title-right">
                                <a href="{{ route('admin.imageGallery') }}" class="btn btn-secondary">
                                    <i class="ri-arrow-left-line"></i>Add Image Gallery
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
                                <h4 class="card-title mb-0">Image Gallery</h4>
                            </div>
                            <!-- end card header -->
                            <div class="card-body">
                                <div class="table-responsive table-card mt-3 mb-1">
                                    <table class="table  dt-responsive nowrap table-striped align-middle table-bordered"
                                        id="rptDeptWiseServiceTable" style="border-collapse: collapse!important;">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="sort">SN</th>
                                                <th class="sort">Image Gallery Title (English)</th>
                                                <th class="sort">Image Gallery Title (Hindi)</th>
                                                <th class="sort">image</th>
                                                <th class="sort">Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($images as $index => $img)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $img->image_title }}</td>
                                                    <td>{{ $img->image_title_hi }}</td>
                                                    <td>
                                                        <img src="{{ route('gallery.show', $img->file_url) }}"
                                                            alt="{{ $img->image_title }}"
                                                            style="height: 60px; width: auto; border-radius: 5px;">
                                                    </td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            {{-- View --}}
                                                            <a href="{{ route('gallery.edit', $img->id) }}?mode=view"
                                                                class="btn btn-sm btn-info" title="View">
                                                                <i class="ri-eye-line"></i>
                                                            </a>

                                                            {{-- Edit --}}
                                                            <a href="{{ route('gallery.edit', $img->id) }}?mode=edit"
                                                                class="btn btn-sm btn-warning" title="Edit">
                                                                <i class="ri-edit-line"></i>
                                                            </a>
                                                            {{-- Delete --}}
                                                            <button type="button"
                                                                class="btn btn-sm btn-danger delete-gallery-btn"
                                                                title="Delete" data-gallery-id="{{ $img->id }}"
                                                                data-gallery-name="{{ $img->title ?? 'Untitled Image' }}">
                                                                <i class="ri-delete-bin-line"></i>
                                                            </button>
                                                        </div>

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
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: "{{ session('success') }}",
                timer: 2000,
                showConfirmButton: false
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: "{{ session('error') }}",
            });
        </script>
    @endif
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".delete-gallery-btn").forEach(function(button) {
                button.addEventListener("click", function() {
                    let galleryId = this.getAttribute("data-gallery-id");
                    let galleryName = this.getAttribute("data-gallery-name");

                    Swal.fire({
                        title: "Are you sure?",
                        text: "You are about to delete: " + galleryName,
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#d33",
                        cancelButtonColor: "#3085d6",
                        confirmButtonText: "Yes, delete it!"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Create a hidden form dynamically and submit
                            let form = document.createElement("form");
                            form.action = "{{ url('admin/gallery-delete') }}/" + galleryId;
                            form.method = "POST";

                            // CSRF token
                            let csrf = document.createElement("input");
                            csrf.type = "hidden";
                            csrf.name = "_token";
                            csrf.value = "{{ csrf_token() }}";
                            form.appendChild(csrf);

                            // Method spoofing DELETE
                            let method = document.createElement("input");
                            method.type = "hidden";
                            method.name = "_method";
                            method.value = "DELETE";
                            form.appendChild(method);

                            document.body.appendChild(form);
                            form.submit();
                        }
                    });
                });
            });
        });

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
