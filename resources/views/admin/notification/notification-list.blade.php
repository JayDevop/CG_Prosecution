@extends('admin.layouts.stateDashboardLayout')
@section('title', $title)
@section('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="{{ asset('admin-assets/css/jquery.dataTables.min.css')}}">
<link rel="stylesheet" href="{{ asset('admin-assets/css/buttons.dataTables.min.css')}}">
<link rel="stylesheet" href="{{ asset('admin-assets/libs/daterangepicker/daterangepicker.css') }}">
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
    .redastrick { color: red; }
    .fieldName { flex: 0 0 40%; text-align: left; color: #012a53; font-size: 14px; }
    .colon { flex: 0 0 5%; text-align: center; color: #012a53; }
    .fieldValue { flex: 1; text-align: left; color: #012A53; font-size: 14px; font-weight: 500; }
    .modal-header { box-shadow: 0 0 12px -6px rgba(0, 0, 0, 0.3); }
    .modal-footer { box-shadow: 0 0 12px -6px rgba(0, 0, 0, 0.3); }
    .table-light {
        --vz-table-color: #ffffff;
        --vz-table-bg: #12285f;
    }
    .text-bg-primary { color: #fff !important; background-color: #cf7035!important; }
    tbody, td, tfoot, th, thead, tr {
        border-color: #cfd4e1; border-style: solid; border-width: 0; text-align: center;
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
                        <h4 class="mb-sm-0">{{ $title }}</h4>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header align-items-center d-flex">
                            <h4 class="card-title mb-0 flex-grow-1">Filter Notification</h4>
                        </div>
                        <div class="card-body">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <form id="notificationFilterForm">
                                <div class="row gy-2">
                                    @csrf
                                    <div class="row">
                                        <div class="col-xxl-2 col-md-6">
                                            <div>
                                                <label for="notification_type_id" class="form-label">Select Type <span class="redastrick">*</span></label>
                                                <select class="form-select mb-3" id="notification_type_id" name="notification_type_id">
                                                    <option value="" selected disabled>Select Type </option>
                                                    @foreach ($notificationtypes as $types)
                                                        <option value="{{$types->id}}"
                                                            {{ request('notification_type_id') == $types->id ? 'selected' : '' }}>
                                                            {{$types->type_en}}&nbsp;({{$types->type_hi}})
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('notification_type_id')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-xxl-2 col-md-6">
                                            <div class="align-items-center mt-4" style="text-align: center;">
                                                <button type="reset" class="btn btn-light">Reset</button>
                                                <button type="submit" class="btn btn-success">Filter</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>

            <!-- List -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                         <div class="card-header">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                                <h5 class="card-title mb-1 mb-md-0">Notifications List</h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive table-card mt-3 mb-1">
                                <table class="table dt-responsive nowrap table-striped align-middle table-bordered" id="col_render_view_notification" style="border-collapse: collapse!important;">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="sort">SN</th>
                                            <th class="sort">Title (Eng)</th>
                                            <th class="sort">Title (हिंदी)</th>
                                            <th class="sort">Type</th>
                                            <th class="sort">Date</th>
                                            <th class="sort">Publish Status</th>
                                            <th class="sort">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="innovationBody" class="list form-check-all"></tbody>
                                </table>
                                <div class="noresult" style="display: none">
                                    <div class="text-center">
                                        <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop" colors="primary:#121331,secondary:#08a88a" style="width:75px;height:75px"></lord-icon>
                                        <h5 class="mt-2">Sorry! No Result Found</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end card -->
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Full Title Modal -->
<div class="modal fade" id="fullTitleModal" tabindex="-1" aria-labelledby="fullTitleLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="fullTitleLabel">Title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p id="fullTitleText" style="white-space: pre-wrap; word-break: break-word;"></p>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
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
<script src="{{ asset('admin-assets/libs/daterangepicker/daterangepicker.js') }}"></script>
<script src="{{ asset('admin-assets/js/forms/daterangepicker-init.js') }}"></script>
<script>
    $(function () {
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });
    });
</script>

<script>
    // Utility
    function decodeHTMLEntities(text) {
        var txt = document.createElement("textarea");
        txt.innerHTML = text ?? '';
        return txt.value;
    }

    // Truncate Title with Read more
    function truncateWithReadMore(full, langLabel) {
        if (!full) return '-';
        const clean = decodeHTMLEntities(full);
        if (clean.length <= 100) return clean;
        const short = clean.substring(0, 100) + '… ';
        return short +
            `<a href="#" class="read-more" data-bs-toggle="modal" data-bs-target="#fullTitleModal" data-full="${$('<div/>').text(clean).html()}">Read more</a>`;
    }

    // Tooltip for truncated names
    $('.truncated').on('mouseenter', function() {
        const $t = $(this);
        if (this.offsetWidth < this.scrollWidth && !$t.attr('title')) {
            $t.attr('title', $t.text());
        }
    });
    $(document).ready(function() {
        let table = $('#col_render_view_notification').DataTable({
            processing: true,
            serverSide: true,
            searching: true,
            ajax: {
                url: "{{ route('admin.fetchNotificationList') }}",
                type: "POST",
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                data: function (d) {
                    let formData = $('#notificationFilterForm').serializeArray();
                    formData.forEach(item => { d[item.name] = item.value; });
                },
                dataSrc: 'data'
            },
            columns: [
                {
                    data: null,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: 'title_en',
                    render: function(data) { return truncateWithReadMore(data, 'en'); }
                },
                {
                    data: 'title_hi',
                    render: function(data) { return truncateWithReadMore(data, 'hi'); }
                },
                { data: 'type_en', render: type => `<span class="badge bg-primary p-2 rounded-pill type-custom">${type}</span>` },
                {
                    data: 'create_datetime',
                    render: function (data) {
                        let dateObj = new Date(data);
                        return `
                            <div class="calendar-badge">
                                <time datetime="${data}">
                                    <span class="day">${String(dateObj.getDate()).padStart(2, '0')}</span>
                                    <span class="month">${dateObj.toLocaleString('default', { month: 'short' })}</span>
                                    <span class="time">${dateObj.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</span>
                                </time>
                            </div>`;
                    }
                },
                // NEW Published column
                {
                    data: null,
                    orderable: false,
                    render: function (row) {
                        const id = row.notification_id;
                        const isPublished = row.is_published === 'Y';
                        const title = isPublished ? 'Published' : 'Unpublished';
                        const icon = isPublished ? 'ri-checkbox-circle-fill text-success' : 'ri-close-circle-fill text-danger';
                        const nextState = isPublished ? 'N' : 'Y';
                        const toggleUrl = "{{ route('admin.toggleParentNotificationPublish', ['id' => '___ID___']) }}".replace('___ID___', id);
                        return `
                            <a href="#" class="toggle-publish" data-id="${id}" data-state="${nextState}" data-current="${isPublished ? 'Y' : 'N'}" data-url="${toggleUrl}" title="${title}">
                                <i class="${icon}" style="font-size:20px;"></i>
                            </a>`;
                    }
                },
                {
                    data: 'notification_id',
                    render: function (id, type, row) {
                        const baseUrl = "{{ route('admin.showNotificationDetails', ['id' => '___ID___']) }}".replace('___ID___', id);
                        return `
                            <a href="${baseUrl}" class="btn btn-success btn-sm" title="View Details">
                                <i class="ri-eye-fill"></i>
                            </a>
                        `;
                    }
                }
            ],
            pageLength: 50
        });

        // Filter submit
        $('#notificationFilterForm').on('submit', function (e) {
            e.preventDefault();
            table.ajax.reload();
        });

        $('#resetFilters').on('click', function () {
            $('#notificationFilterForm')[0].reset();
            table.ajax.reload();
        });
    });

    $('#fullTitleModal').on('show.bs.modal', function(event) {
        var link = $(event.relatedTarget);
        var full = link.data('full') || '';
        $(this).find('#fullTitleText').html(full);
    });

    $(document).ready(function() {
        $('#scroll-long-outer-modal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var notificationId = button.data('id');
            var title = button.data('title');
            var type = button.data('type');
            var modal = $(this);
            modal.find('#notification_id').val(notificationId);
            modal.find('#notification_title_en').val(title);
            modal.find('#notification_type').val(type);
            document.getElementById('notify_title').innerText = title;
            $('#notificationForm').find('span.text-danger').text('');
        });
    });


    $(document).on('click', '.toggle-publish', function(e) {
        e.preventDefault();
        const el = $(this);
        const id = el.data('id');
        const newState = el.data('state');
        const url = el.data('url');
        const actionWord = newState === 'Y' ? 'publish' : 'unpublish';

        Swal.fire({
            title: 'Are you sure?',
            text: `Do you want to ${actionWord} this notification?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes',
            cancelButtonText: 'No'
        }).then((result) => {
            if (!result.isConfirmed) return;

            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    is_published: newState
                },
                success: function(resp) {
                    Swal.fire('Done', 'Status updated', 'success').then(() => {
                        $('#col_render_view_notification').DataTable().ajax.reload(null, false);
                    });
                },
                error: function(xhr) {
                    console.error('Toggle error:', xhr.status, xhr.responseText);
                    let msg = 'Could not update status';
                    if (xhr.status === 419) msg = 'Session expired or CSRF mismatch. Refresh the page and try again.';
                    Swal.fire('Error', msg, 'error');
                }
            });
        });
    });


    $('#desc_english').summernote({
        placeholder: 'Enter Description in English',
        tabsize: 2,
        height: 180,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'clear']],
            ['fontname', ['fontname']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['height', ['height']],
        ]
    });
    $('#desc_hindi').summernote({
        placeholder: 'Enter Description in Hindi',
        tabsize: 2,
        height: 180,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'clear']],
            ['fontname', ['fontname']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['height', ['height']],
        ]
    });

    // File validation
    document.getElementById('uploadFile').addEventListener('change', function() {
        const allowedExtensions = ['pdf', 'jpg', 'jpeg', 'zip'];
        const fileInput = this;
        const file = fileInput.files[0];
        const errorSpan = fileInput.nextElementSibling;
        if (!file) { errorSpan.textContent = ''; return; }
        const fileName = file.name;
        const fileExtension = fileName.split('.').pop().toLowerCase();
        const maxSizeInBytes = 2 * 1024 * 1024; // 2 MB
        if (!allowedExtensions.includes(fileExtension)) {
            errorSpan.textContent = 'Only PDF, JPG, or ZIP files are allowed.';
            fileInput.value = '';
        } else if (file.size > maxSizeInBytes) {
            errorSpan.textContent = 'File size must not exceed 2 MB.';
            fileInput.value = '';
        } else {
            errorSpan.textContent = '';
        }
    });

    $(document).ready(function() {
        $('#notificationForm').on('submit', function(e) {
            e.preventDefault();
            $('.text-danger').text('');
            var fileInput = $('#uploadFile').get(0).files.length;
            var urlInput = $('#url1').val().trim();
            if (fileInput === 0 && urlInput === '') {
                alert('Please provide either a file or a URL.');
                return;
            }
            var formData = new FormData(this);
            $.ajax({
                type: 'POST',
                url: $(this).attr('action'),
                data: formData,
                contentType: false,
                processData: false,
                beforeSend: function() { $('#loadingOverlay').show(); },
                success: function(response) {
                    $('#scroll-long-outer-modal').modal('hide');
                    $('#notificationForm').find('span.text-danger').text('');
                    $('#notificationForm').find('.is-invalid').removeClass('is-invalid');
                    Swal.fire({ title: 'Success!', text: 'Notification added successfully!', confirmButtonText: 'OK' })
                    .then(() => {
                        $('#notificationForm')[0].reset();
                        location.reload();
                    });
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, value) {
                            var errorSpan = $('[name="' + key + '"]').siblings('span.text-danger');
                            errorSpan.text(value[0]);
                        });
                    } else {
                        console.error('Error Status:', xhr.status);
                        console.error('Response Text:', xhr.responseText);
                        Swal.fire({ title: 'Error!', text: 'An error occurred. Please try again.', confirmButtonText: 'OK' });
                    }
                },
                complete: function() { $('#loadingOverlay').hide(); }
            });
        });
    });

    // Daterangepicker
    $(function() {
        $('input[name="date_range"]').daterangepicker({
            autoUpdateInput: false,
            locale: { format: 'DD/MM/YYYY' },
            opens: 'left'
        });
    });
    $('input[name="date_range"]').on('apply.daterangepicker', function(ev, picker) {
        $(this).val(picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY'));
    });
    $('input[name="date_range"]').on('cancel.daterangepicker', function(ev, picker) {
        $(this).val('');
    });
</script>
@endsection
