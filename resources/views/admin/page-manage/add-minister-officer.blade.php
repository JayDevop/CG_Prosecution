@extends('admin.layouts.stateDashboardLayout')
@section('title', '')

@section('styles')
    <link rel="stylesheet" href="{{ asset('admin-assets/css/plugins/summernote/summernote-lite.min.css') }}">
    <style>
        /* Custom styles for proper layout */
        .main-content {
            margin-left: 0;
            padding: 0;
            min-height: 100vh;
        }

        .page-content {
            padding: 1.5rem;
            margin-left: 0;
            width: 100%;
        }

        /* Fix sidebar overlap issues */
        @media (min-width: 992px) {
            .main-content {
                margin-left: 260px;
                /* Large sidebar width */
            }
        }

        /* Additional fix for sidebar overlap */
        body[data-sidebar-size="lg"] .main-content {
            margin-left: 260px;
        }

        /* When sidebar is collapsed */
        body[data-sidebar-size="sm"] .main-content {
            margin-left: 70px;
        }

        @media (max-width: 991.98px) {
            .main-content {
                margin-left: 0;
            }
        }

        /* Ensure content doesn't get hidden behind sidebar */
        .container-fluid {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .card {
            margin-bottom: 1.5rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            padding: 1rem 1.5rem;
        }

        .card-body {
            padding: 1.5rem;
        }

        .table-responsive {
            border-radius: 0.375rem;
            overflow-x: auto;
            margin: 0;
            padding: 0;
        }

        /* Ensure table doesn't get cut off */
        .table {
            margin-bottom: 0;
            width: 100%;
            min-width: 800px;
            /* Ensure minimum width for table */
        }

        /* Fix any potential z-index issues */
        .card {
            position: relative;
            z-index: 1;
        }

        .add-profile-container {
            background-color: #0d6efd;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            transition: background-color 0.15s ease-in-out;
        }

        .add-profile-container:hover {
            background-color: #0b5ed7;
            color: white;
        }

        .add-profile-container i {
            font-size: 1rem;
        }

        .add-profile-container span {
            font-weight: 500;
        }

        /* Ensure proper spacing for form elements */
        .form-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .form-control {
            margin-bottom: 1rem;
        }

        /* Image preview styling */
        #preview,
        #previewNew {
            max-width: 200px;
            max-height: 200px;
            border-radius: 0.375rem;
            border: 1px solid #dee2e6;
        }

        /* Calendar badge styling */
        .calendar-badge {
            display: inline-block;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            padding: 0.5rem;
            text-align: center;
            min-width: 60px;
        }

        .calendar-badge time {
            display: block;
            font-size: 0.875rem;
        }

        .calendar-badge .day {
            font-weight: 600;
            color: #495057;
        }

        .calendar-badge .month {
            font-size: 0.75rem;
            color: #6c757d;
            text-transform: uppercase;
        }

        /* Table styling */
        .table-cell-position-center {
            text-align: center;
            vertical-align: middle;
        }

        .text-center-heading {
            text-align: center;
            font-weight: 600;
            background-color: #f8f9fa;
        }

        /* Loading overlay */
        #loadingOverlay {
            z-index: 9999;
        }

        /* Modal improvements */
        .modal-lg {
            max-width: 800px;
        }

        .modal-body {
            padding: 1.5rem;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .page-content {
                padding: 1rem;
            }

            .card-body {
                padding: 1rem;
            }

            .add-profile-container {
                padding: 0.375rem 0.75rem;
                font-size: 0.875rem;
            }

            .main-content {
                margin-left: 0 !important;
            }
        }

        /* Ensure table is fully visible on all screen sizes */
        @media (max-width: 1200px) {
            .table-responsive {
                overflow-x: scroll;
            }

            .table {
                min-width: 1000px;
            }
        }

        /* Force proper spacing for content */
        .row {
            margin-left: 0;
            margin-right: 0;
        }

        .col-12 {
            padding-left: 0;
            padding-right: 0;
        }

        /* Pagination styling - Ultra-specific overrides */
        .pagination-container .pagination,
        .pagination-container ul.pagination,
        .pagination-container nav .pagination {
            margin-bottom: 0 !important;
            font-size: 0.75rem !important;
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 0.2rem !important;
            list-style: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .pagination-container .pagination .page-link,
        .pagination-container ul.pagination .page-link,
        .pagination-container nav .pagination .page-link {
            color: #6c757d !important;
            border: 1px solid #dee2e6 !important;
            padding: 0.2rem 0.35rem !important;
            font-size: 0.75rem !important;
            min-width: 28px !important;
            height: 28px !important;
            text-align: center !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            line-height: 1 !important;
            border-radius: 0.2rem !important;
            text-decoration: none !important;
        }

        .pagination-container .pagination .page-item.active .page-link,
        .pagination-container ul.pagination .page-item.active .page-link,
        .pagination-container nav .pagination .page-item.active .page-link {
            background-color: #0d6efd !important;
            border-color: #0d6efd !important;
            color: white !important;
        }

        .pagination-container .pagination .page-link:hover,
        .pagination-container ul.pagination .page-link:hover,
        .pagination-container nav .pagination .page-link:hover {
            color: #0a58ca !important;
            background-color: #e9ecef !important;
            border-color: #dee2e6 !important;
        }

        .pagination-container .pagination .page-item.disabled .page-link,
        .pagination-container ul.pagination .page-item.disabled .page-link,
        .pagination-container nav .pagination .page-item.disabled .page-link {
            color: #6c757d !important;
            background-color: #fff !important;
            border-color: #dee2e6 !important;
            opacity: 0.6 !important;
        }

        /* Override any large icons or arrows */
        .pagination-container .pagination .page-link svg,
        .pagination-container .pagination .page-link i,
        .pagination-container ul.pagination .page-link svg,
        .pagination-container ul.pagination .page-link i,
        .pagination-container nav .pagination .page-link svg,
        .pagination-container nav .pagination .page-link i {
            width: 0.75rem !important;
            height: 0.75rem !important;
            font-size: 0.75rem !important;
        }

        /* Target specific pagination elements */
        .pagination-container .pagination li,
        .pagination-container ul.pagination li,
        .pagination-container nav .pagination li {
            display: inline-block !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        /* Custom pagination container */
        .pagination-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .pagination-info {
            font-size: 0.875rem;
            color: #6c757d;
        }

        /* Pagination arrow styling */
        .pagination .page-link svg {
            width: 1rem;
            height: 1rem;
        }

        /* Ensure pagination doesn't break layout */
        .pagination {
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 0.25rem !important;
            list-style: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        /* Override any conflicting styles */
        .pagination li {
            display: inline-block !important;
            margin: 0 !important;
        }

        /* Ensure table and pagination don't interfere */
        .table-responsive {
            margin-bottom: 0 !important;
        }

        .pagination-container {
            margin-top: 1rem !important;
            padding: 0.5rem 0 !important;
        }

        /* Responsive pagination */
        @media (max-width: 768px) {
            .pagination-container {
                flex-direction: column;
                align-items: center;
                gap: 0.5rem;
            }

            .pagination-container .pagination,
            .pagination-container ul.pagination,
            .pagination-container nav .pagination {
                justify-content: center !important;
                flex-wrap: wrap !important;
            }

            .pagination-container .pagination .page-link,
            .pagination-container ul.pagination .page-link,
            .pagination-container nav .pagination .page-link {
                padding: 0.15rem 0.25rem !important;
                font-size: 0.7rem !important;
                min-width: 24px !important;
                height: 24px !important;
            }
        }

        /* Extra small screens */
        @media (max-width: 480px) {
            .pagination-container .pagination .page-link,
            .pagination-container ul.pagination .page-link,
            .pagination-container nav .pagination .page-link {
                padding: 0.1rem 0.2rem !important;
                font-size: 0.65rem !important;
                min-width: 22px !important;
                height: 22px !important;
            }

            .pagination-info {
                font-size: 0.7rem !important;
            }
        }

        /* Force override any conflicting styles */
        .pagination-container * {
            box-sizing: border-box !important;
        }

        /* Additional specificity for stubborn styles */
        .card-body .pagination-container .pagination,
        .card-body .pagination-container ul.pagination,
        .card-body .pagination-container nav .pagination {
            font-size: 0.75rem !important;
        }

        .card-body .pagination-container .pagination .page-link,
        .card-body .pagination-container ul.pagination .page-link,
        .card-body .pagination-container nav .pagination .page-link {
            padding: 0.2rem 0.35rem !important;
            font-size: 0.75rem !important;
            min-width: 28px !important;
            height: 28px !important;
        }

        /* Custom pagination wrapper */
        .custom-pagination {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .custom-pagination .pagination {
            margin: 0 !important;
            padding: 0 !important;
        }

        .custom-pagination .pagination .page-link {
            padding: 0.2rem 0.35rem !important;
            font-size: 0.75rem !important;
            min-width: 28px !important;
            height: 28px !important;
            border-radius: 0.2rem !important;
        }

        .custom-pagination .pagination .page-item {
            margin: 0 0.1rem !important;
        }

        /* Read-only designation field styling */
        #new_designation_en[readonly] {
            background-color: #f8f9fa !important;
            color: #6c757d !important;
            border-color: #dee2e6 !important;
            cursor: not-allowed !important;
            opacity: 0.8 !important;
        }

        #new_designation_en[readonly]:focus {
            background-color: #f8f9fa !important;
            color: #6c757d !important;
            border-color: #dee2e6 !important;
            box-shadow: none !important;
        }

        /* Disabled designation field styling */
        #new_designation_en:disabled {
            background-color: #e9ecef !important;
            color: #6c757d !important;
            border-color: #ced4da !important;
            cursor: not-allowed !important;
            opacity: 0.65 !important;
        }

        /* Read-only Hindi designation field styling */
        #new_designation_hi[readonly] {
            background-color: #f8f9fa !important;
            color: #6c757d !important;
            border-color: #dee2e6 !important;
            cursor: not-allowed !important;
            opacity: 0.8 !important;
        }

        #new_designation_hi[readonly]:focus {
            background-color: #f8f9fa !important;
            color: #6c757d !important;
            border-color: #dee2e6 !important;
            box-shadow: none !important;
        }

        /* Disabled Hindi designation field styling */
        #new_designation_hi:disabled {
            background-color: #e9ecef !important;
            color: #6c757d !important;
            border-color: #ced4da !important;
            cursor: not-allowed !important;
            opacity: 0.65 !important;
        }

        /* Summernote toolbar button styling */
        .note-toolbar {
            background-color: #f8f9fa !important;
            border-bottom: 1px solid #dee2e6 !important;
        }

        .note-toolbar .note-btn,
        .note-toolbar .note-btn-group .note-btn,
        .note-toolbar button,
        .note-toolbar .btn {
            color: #000000 !important;
            background-color: #ffffff !important;
            border: 1px solid #ced4da !important;
            font-weight: normal !important;
        }

        .note-toolbar .note-btn:hover,
        .note-toolbar .note-btn-group .note-btn:hover,
        .note-toolbar button:hover,
        .note-toolbar .btn:hover {
            background-color: #e9ecef !important;
            color: #000000 !important;
            border-color: #adb5bd !important;
        }

        .note-toolbar .note-btn-group .note-btn.active,
        .note-toolbar .note-btn.active {
            background-color: #007bff !important;
            color: #ffffff !important;
            border-color: #007bff !important;
        }

        .note-toolbar .note-btn-group .note-btn.active:hover,
        .note-toolbar .note-btn.active:hover {
            background-color: #0056b3 !important;
            color: #ffffff !important;
        }

        /* Force black color for all toolbar elements */
        .note-toolbar * {
            color: #000000 !important;
        }

        .note-toolbar .note-btn-group .note-btn * {
            color: #000000 !important;
        }

        .note-toolbar .note-btn-group .note-btn.active * {
            color: #ffffff !important;
        }

        /* Required field asterisk styling */
        .required-field {
            color: #dc3545;
            font-weight: bold;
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
                            <h4 class="mb-sm-0">Manage Profile</h4>
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                    <li class="breadcrumb-item active">Manage Profile</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header align-items-center d-flex">
                                <h4 class="card-title mb-0 flex-grow-1">Add Profile</h4>
                                <div class="flex-shrink-0">

                                    <div class="add-profile-container d-inline-flex align-items-center"
                                        data-bs-toggle="modal" data-bs-target="#addProfileModal" style="cursor: pointer;">
                                        <i id="add-profile-icon" class="fa-solid fa-user me-2"></i>
                                        <span class="add-profile-text">Add New Profile</span>
                                    </div>

                                    {{-- <div class="add-profile-container d-inline-flex align-items-center"
                                        data-bs-toggle="modal" data-bs-target="#addProfileModal" style="cursor: pointer;">
                                        <i id="add-profile-icon" class="fa-solid fa-user me-2"></i>
                                        <span class="add-profile-text">Add New Profile</span>
                                    </div> --}}

                                </div>
                            </div><!-- end card header -->
                            <div class="card-body">
                                <!-- Loading Overlay -->
                                <div id="loadingOverlay"
                                    style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999;">
                                    <div
                                        style="position:absolute; top:50%; left:50%; transform: translate(-50%, -50%); text-align:center; color:#fff;">
                                        <div class="spinner-border text-light" style="width:3rem;height:3rem;"></div>
                                        <div class="mt-3 fs-5">Please wait, Saving Profile...</div>
                                    </div>
                                </div>
                                {{-- @if (!empty($cmImagePath))
                                    <form method="POST" id="saveCMProfileForm" action="{{ route('saveCMProfile') }}"
                                        enctype="multipart/form-data">
                                        @csrf

                                        <input type="hidden" id="cmId" name="cmId" value="{{ $cmProfile->id }}">

                                        <!-- Designation Display (Read-only) -->
                                        @if(!empty($cmProfile->designation_en))
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Designation in English</label>
                                                <div class="form-control-plaintext bg-light p-2 rounded border">
                                                    <strong>{{ $cmProfile->designation_en }}</strong>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Designation in Hindi</label>
                                                <div class="form-control-plaintext bg-light p-2 rounded border">
                                                    <strong>{{ $cmProfile->designation_hi ?? 'N/A' }}</strong>
                                                </div>
                                            </div>
                                        </div>
                                        @endif

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label" for="cm_name_en">Name in English</label>
                                                <input type="text" id="cm_name_en" name="cm_name_en" class="form-control"
                                                    placeholder="Enter Name in English"
                                                    value="{{ old('cm_name_en', $cmProfile->cm_name_en ?? '') }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="cm_name_hi">Name in Hindi</label>
                                                <input type="text" id="cm_name_hi" name="cm_name_hi" class="form-control"
                                                    placeholder="Enter Name in Hindi"
                                                    value="{{ old('cm_name_hi', $cmProfile->cm_name_hi ?? '') }}">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-12">
                                                <label class="form-label" for="message">Message (Optional)</label>
                                                <textarea id="message" name="message" class="form-control"
                                                    rows="3" placeholder="Enter any additional message or notes">{{ old('message', $cmProfile->message ?? '') }}</textarea>
                                            </div>
                                        </div>

                                        <div class="row mb-3" id="cm-div">
                                            <div class="col-md-6">
                                                <label class="form-label" for="myDate">Term Start Date</label>
                                                <input type="text" id="termStartDate" name="termStartDate"
                                                    class="form-control" value="{{ $cmProfile->term_start_date }}" disabled>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="uploadFile">Upload Image</label>
                                                <input class="form-control" id="uploadFile" name="upload_file"
                                                    type="file">
                                                <div id="uploadFileError" class="text-danger" style="display: none;"></div>
                                            </div>
                                        </div>


                                        <br>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                @php
                                                    $imagePath = route(
                                                        'file.profile.image',
                                                        base64_encode($cmImagePath),
                                                    );
                                                @endphp
                                                @if (empty($imagePath))
                                                    <div id="noPreview" class="text-muted">No preview available</div>
                                                @endif
                                                <img id="preview" src="{{ isset($cmImagePath) ? $imagePath : '#' }}"
                                                    alt="Image Preview"
                                                    style="{{ isset($imagePath) ? '' : 'display:none;' }}">
                                            </div>
                                        </div>
                                        <div class="form-check mt-3">
                                            <input class="form-check-input" type="checkbox" id="termEndDate"
                                                name="termEndDate">
                                            <label class="form-check-label ms-2" for="termEndDate">
                                                In-active this profile
                                            </label>
                                        </div>

                                        <div id="datePickerContainer" style="display: none; margin-top: 0.5rem;">
                                            <label class="form-check-label ms-2" for="conditionalDatePicker">
                                                End Term Date
                                                <input type="date" class="form-control" id="conditionalDatePicker"
                                                    name="conditionalDatePicker" value="{{ old('date', date('Y-m-d')) }}"
                                                    onfocus="this.showPicker?.()">
                                        </div>
                                        <br><br>
                                        <div class="row">
                                            <div class="col-md-12 text-start">
                                                <button type="submit" id="updateProfile"
                                                    class="btn btn-primary">Update</button>
                                            </div>
                                        </div>
                                    </form>
                                @endif --}}
                            </div>
                        </div>
                    </div>
                </div>
                <!--end row-->

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header align-items-center d-flex">
                                <h4 class="card-title mb-0 flex-grow-1">List Of Profiles</h4>
                            </div><!-- end card header -->
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="col_render_view_all_cm_profile" class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th class="text-center-heading" style="width: 10%;">Sr. No.</th>
                                                <th class="text-center-heading" style="width: 16%;">CMName (Eng)</th>
                                                <th class="text-center-heading" style="width: 16%;">CMName (हिंदी)</th>
                                                <th class="text-center-heading" style="width: 12%">Term Start Date</th>
                                                <th class="text-center-heading" style="width: 12%">Term End Date</th>
                                                <th class="text-center-heading" style="width: 10%">IsVisible</th>
                                                <th class="text-center-heading" style="width: 10%">IsActive</th>
                                                <th class="text-center-heading" style="width: 12%">Created Time</th>
                                                <th class="text-center-heading" style="width: 8%">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($allCMProfilesList as $cmProfile)
                                                <tr>
                                                    <td>
                                                        <div class="table-cell-position-center">
                                                            {{ ($allCMProfilesList->currentPage() - 1) * $allCMProfilesList->perPage() + $loop->iteration }}
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="table-cell-position-center">
                                                            {{ $cmProfile->cm_name_en }}
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="table-cell-position-center">
                                                            {{ $cmProfile->cm_name_hi }}
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="table-cell-position-center ">
                                                            <div class="calendar-badge">
                                                                <time datetime="{{ $cmProfile->term_start_date }}">
                                                                    <span
                                                                        class="day">{{ \Carbon\Carbon::parse($cmProfile->term_start_date)->format('d') }}</span>
                                                                    <span
                                                                        class="month">{{ \Carbon\Carbon::parse($cmProfile->term_start_date)->format('M') }}</span>
                                                                    {{-- <span
                                                                class="time">{{ \Carbon\Carbon::parse($cmProfile->term_start_date)->format('h:i A') }}</span> --}}
                                                                </time>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="table-cell-position-center">
                                                            <div class="calendar-badge">
                                                                <time datetime="{{ $cmProfile->term_end_date ?? '' }}">
                                                                    @if ($cmProfile->term_end_date)
                                                                        <span
                                                                            class="day">{{ \Carbon\Carbon::parse($cmProfile->term_end_date)->format('d') }}</span>
                                                                        <span
                                                                            class="month">{{ \Carbon\Carbon::parse($cmProfile->term_end_date)->format('M') }}</span>
                                                                    @else
                                                                        -
                                                                    @endif
                                                                </time>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="table-cell-position-center">
                                                            <div class="form-check form-switch d-flex justify-content-center">
                                                                <input class="form-check-input visibility-toggle"
                                                                    type="checkbox"
                                                                    data-profile-id="{{ $cmProfile->id }}"
                                                                    {{ $cmProfile->is_visible == 1 ? 'checked' : '' }}>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="table-cell-position-center">
                                                            @if ($cmProfile->is_active == 0)
                                                                <span class="badge bg-danger">Inactive</span>
                                                            @else
                                                                <span class="badge bg-success">Active</span>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="table-cell-position-center ">
                                                            <div class="calendar-badge">
                                                                <time datetime="{{ $cmProfile->created_at }}">
                                                                    <span
                                                                        class="day">{{ \Carbon\Carbon::parse($cmProfile->created_at)->format('d') }}</span>
                                                                    <span
                                                                        class="month">{{ \Carbon\Carbon::parse($cmProfile->created_at)->format('M') }}</span>
                                                                    {{-- <span
                                                                class="time">{{ \Carbon\Carbon::parse($cmProfile->created_at)->format('h:i A') }}</span> --}}
                                                                </time>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="table-cell-position-center">
                                                            <a href="{{ route('editCMProfile', $cmProfile->id) }}" class="btn btn-sm btn-primary">
                                                                <i class="fa fa-edit"></i> Edit
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Pagination Links -->
                                <div class="pagination-container mt-3">
                                    <div class="pagination-info">
                                        Showing {{ $allCMProfilesList->firstItem() ?? 0 }} to {{ $allCMProfilesList->lastItem() ?? 0 }} of {{ $allCMProfilesList->total() }} entries
                                    </div>
                                    <div class="custom-pagination">
                                        {{ $allCMProfilesList->appends(request()->query())->links('pagination::bootstrap-4') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end row-->
                </div> <!-- container-fluid -->
            </div><!-- End Page-content -->
        </div>

        <div class="modal fade" id="addProfileModal" tabindex="-1" aria-labelledby="addProfileModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg"> <!-- use modal-lg or modal-xl as needed -->
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addProfileModalLabel">Add New Profile</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="card-body">
                            <div class="heading-profile">
                                <h4 class="card-title mb-3">Add Profile</h4>
                            </div>

                            <form method="POST" id="saveNewCMProfileForm" action="javascript:void(0);" enctype="multipart/form-data">
                                @csrf

                                <!-- Profile Type Selection (Hidden in Edit Mode) -->
                                <div class="row mb-3" id="profile-type-section">
                                    <div class="col-md-6">
                                        <label class="form-label" for="new_profile_type">Profile Type <span class="required-field">*</span></label>
                                        <select id="new_profile_type" name="new_profile_type" class="form-control" required>
                                            <option value="">Select Profile Type</option>
                                            <option value="Minister">Minister</option>
                                            <option value="CM">CM</option>
                                            <option value="Governor">Governor</option>
                                            <option value="Secretary">Secretary</option>
                                            <option value="Director">Director</option>
                                            <option value="Employee">Employee</option>
                                            <option value="Officer">Officer</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label" for="new_designation_en">Designation in English</label>
                                        <input type="text" id="new_designation_en" name="new_designation_en" class="form-control"
                                            placeholder="Select Profile Type first" disabled>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="new_designation_hi">Designation in Hindi</label>
                                        <input type="text" id="new_designation_hi" name="new_designation_hi" class="form-control"
                                            placeholder="Select Profile Type first" disabled>
                                    </div>
                                </div>


                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label" for="cm_name_en">Name in English <span class="required-field">*</span></label>
                                        <input type="text" id="new_cm_name_en" name="new_cm_name_en"
                                            class="form-control" placeholder="Enter Name in English" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="cm_name_hi">Name in Hindi <span class="required-field">*</span></label>
                                        <input type="text" id="new_cm_name_hi" name="new_cm_name_hi"
                                            class="form-control" placeholder="Enter Name in Hindi" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <label class="form-label" for="new_message">Message (Optional)</label>
                                        <textarea id="new_message" name="new_message" class="form-control"
                                            rows="3" placeholder="Enter any additional message or notes"></textarea>
                                    </div>
                                </div>

                                <div class="row mb-3" id="cm-div">
                                    <div class="col-md-6">
                                        <label class="form-label" for="myDate">Term Start Date <span class="required-field">*</span></label>
                                        <input type="date" id="newTermStartDate" name="newTermStartDate"
                                            class="form-control" value="{{ old('date', date('Y-m-d')) }}"
                                            onclick="this.showPicker?.()">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="uploadFileNew">Profile Image Upload <span class="required-field">*</span></label>
                                        <input class="form-control" id="uploadFileNew" name="upload_file_new"
                                            type="file">
                                        <div id="uploadFileNewError" class="text-danger" style="display: none;"></div>

                                        <!-- Current Image Preview (for edit mode) -->
                                        <div id="currentImagePreview" class="mt-2" style="display: none;">
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Current Image:</label>
                                                    <div id="noCurrentPreview" class="text-muted" style="display: none;">No preview available</div>
                                                    <img id="currentImage" src="" alt="Current Image Preview"
                                                        style="max-width: 200px; max-height: 200px; border: 1px solid #ddd; border-radius: 5px; display: none;">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- New Image Preview (for new uploads) -->
                                        <div id="newImagePreview" class="mt-2" style="display: none;">
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">New Image Preview:</label>
                                                    <div id="noNewPreview" class="text-muted" style="display: none;">No preview available</div>
                                                    <img id="previewNew" src="" alt="New Image Preview"
                                                        style="max-width: 200px; max-height: 200px; border: 1px solid #ddd; border-radius: 5px; display: none;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <br>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        {{-- <label class="form-label" for="myDate">Visible/InVisible</label>
                                        <div class="d-flex align-items-center">
                                            <div class="col-md-6">
                                                <div class="form-check form-switch form-switch-lg">
                                                    <input type="hidden" name="visibleToggle" value="0">
                                                    <input class="form-check-input" checked type="checkbox"
                                                        id="visibleToggle" name="visibleToggle" value="1">
                                                </div>
                                            </div>

                                        </div> --}}
                                    </div>
                                    <div class="col-md-6">
                                        <img id="previewNew" src="#" alt="Image Preview"
                                            style="display:none; max-width: 100%; height: auto;">
                                    </div>
                                </div>
                                <br><br>
                                <div class="row">
                                    <div class="col-md-12 text-start">
                                        <button type="button" id="submitProfile" class="btn btn-primary">Submit</button>
                                    </div>
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection

    @section('scripts')
        <script src="{{ asset('admin-assets/js/summernote/summernote-lite.min.js') }}"></script>
        <script>

            $(document).ready(function() {
                // DataTable removed - using Laravel pagination instead

                const _URLNew = window.URL || window.webkitURL;

                // Summernote init
                $('#new_message').summernote({
                    placeholder: 'Enter any additional message or notes',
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

                // Handle profile type change for new form using event delegation
                $(document).on('change', '#new_profile_type', function() {
                    const selectedValue = $(this).val();
                    const designationEnField = $('#new_designation_en');
                    const designationHiField = $('#new_designation_hi');

                    // Hindi translations for predefined roles
                    const hindiTranslations = {
                        'Minister': 'मंत्री',
                        'CM': 'मुख्यमंत्री',
                        'Governor': 'राज्यपाल',
                        'Secretary': 'सचिव',
                        'Director': 'निदेशक',
                        'Employee': 'कर्मचारी'
                    };

                    if (selectedValue === 'Officer') {
                        // Officer: Allow custom designation input for both fields
                        designationEnField.prop('disabled', false);
                        designationEnField.removeAttr('readonly');
                        designationEnField.val('');
                        designationEnField.attr('placeholder', 'Enter Designation in English');

                        designationHiField.prop('disabled', false);
                        designationHiField.removeAttr('readonly');
                        designationHiField.val('');
                        designationHiField.attr('placeholder', 'Enter Designation in Hindi');
                    } else if (selectedValue === 'Minister' || selectedValue === 'CM' || selectedValue === 'Governor' ||
                               selectedValue === 'Secretary' || selectedValue === 'Director' || selectedValue === 'Employee') {
                        // Predefined roles: Show selected value as read-only in both languages
                        designationEnField.prop('disabled', false);
                        designationEnField.val(selectedValue);
                        designationEnField.attr('placeholder', 'Designation: ' + selectedValue);
                        designationEnField.attr('readonly', true);

                        designationHiField.prop('disabled', false);
                        designationHiField.val(hindiTranslations[selectedValue] || selectedValue);
                        designationHiField.attr('placeholder', 'Designation: ' + (hindiTranslations[selectedValue] || selectedValue));
                        designationHiField.attr('readonly', true);
                    } else {
                        // No selection: Reset both fields
                        designationEnField.prop('disabled', true);
                        designationEnField.val('');
                        designationEnField.attr('placeholder', 'Select Profile Type first');
                        designationEnField.removeAttr('readonly');

                        designationHiField.prop('disabled', true);
                        designationHiField.val('');
                        designationHiField.attr('placeholder', 'Select Profile Type first');
                        designationHiField.removeAttr('readonly');
                    }
                });


                // Reset modal when opened for new profile
                $('.add-profile-container').on('click', function() {
                    // Update modal title
                    $('#addProfileModalLabel').text('Add New Profile');
                    $('.card-title').text('Add Profile');

                    // Show profile type section
                    $('#profile-type-section').show();

                    // Hide image previews
                    $('#currentImagePreview').hide();
                    $('#newImagePreview').hide();
                    $('#currentImage').hide();
                    $('#noCurrentPreview').hide();
                    $('#previewNew').hide();
                    $('#noNewPreview').hide();

                    // Clear form fields
                    $('#new_profile_type').val('');
                    $('#new_designation_en').val('').prop('disabled', true).removeAttr('readonly').attr('placeholder', 'Select Profile Type first');
                    $('#new_designation_hi').val('').prop('disabled', true).removeAttr('readonly').attr('placeholder', 'Select Profile Type first');
                    $('#new_cm_name_en').val('');
                    $('#new_cm_name_hi').val('');
                    $('#new_message').summernote('reset');
                    $('#newTermStartDate').val('{{ date('Y-m-d') }}');
                    $('#uploadFileNew').val('');
                    $('#uploadFileNewError').hide();
                });

                // Also bind the event when modal is shown
                $('#addProfileModal').on('shown.bs.modal', function() {
                    // Modal is shown
                });

                // Handle visibility toggle
                $(document).on('change', '.visibility-toggle', function() {
                    const profileId = $(this).data('profile-id');
                    const isVisible = $(this).is(':checked') ? 1 : 0;
                    const toggle = $(this);

                    // Disable toggle during request
                    toggle.prop('disabled', true);

                    $.ajax({
                        url: '{{ route("toggleProfileVisibility") }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            profile_id: profileId,
                            is_visible: isVisible
                        },
                        success: function(response) {
                            if (response.status) {
                                // Show success message
                                Swal.fire({
                                    title: 'Success',
                                    text: response.message,
                                    icon: 'success',
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                            } else {
                                // Revert toggle on error
                                toggle.prop('checked', !isVisible);
                                Swal.fire('Error', response.message || 'Failed to update visibility', 'error');
                            }
                        },
                        error: function(xhr) {
                            // Revert toggle on error
                            toggle.prop('checked', !isVisible);
                            Swal.fire('Error', 'Failed to update visibility. Please try again.', 'error');
                        },
                        complete: function() {
                            // Re-enable toggle
                            toggle.prop('disabled', false);
                        }
                    });
                });

                // Use event delegation to handle clicks on dynamically loaded content
                $(document).on('click', '#submitProfile', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const fileInput = document.getElementById('uploadFileNew');
                    const file = fileInput.files[0];

                    // Validate image existence
                    if (!file) {
                        Swal.fire('Oops', 'Please upload an image.', 'warning');
                        return;
                    }

                    // Validate file type
                    if (!file.type.startsWith('image/')) {
                        Swal.fire('Oops', 'The file must be an image (jpg/png/jpeg).', 'error');
                        fileInput.value = '';
                        return;
                    }

                    // Validate file size
                    const sizeKB = file.size / 1024;
                    if (sizeKB > 50) {
                        Swal.fire('Oops', 'Image must be 50 KB or less.', 'error');
                        fileInput.value = '';
                        return;
                    }

                    // Validate dimensions
                    const img = new Image();
                    const objectUrl = _URLNew.createObjectURL(file);

                    img.onload = function() {
                        const width = img.width;
                        const height = img.height;

                    // Check square ratio
                    if (width !== height) {
                        Swal.fire('Oops', 'Image must be square (width and height equal).', 'error');
                        fileInput.value = '';
                            _URLNew.revokeObjectURL(objectUrl);
                        return;
                    }

                    // Check maximum dimension
                    if (width > 400 || height > 400) {
                        Swal.fire('Oops', 'Image dimensions must be 400×400 px or smaller.', 'error');
                        fileInput.value = '';
                            _URLNew.revokeObjectURL(objectUrl);
                        return;
                    }

                    // At this point: square and ≤400px
                    addNewCMProfileAjax();
                        _URLNew.revokeObjectURL(objectUrl);
                    };

                    img.onerror = () => {
                        Swal.fire('Oops', 'Invalid image file.', 'error');
                        fileInput.value = '';
                        _URLNew.revokeObjectURL(objectUrl);
                    };

                    img.src = objectUrl;
                });


            });

            const uploadFileNew = document.getElementById('uploadFileNew');
            if (uploadFileNew) {
                uploadFileNew.addEventListener('change', function(event) {
                const file = event.target.files[0];
                const preview = document.getElementById('previewNew');

                if (file) {
                    // Use object URL for efficient preview
                    const objectUrl = URL.createObjectURL(file);
                    preview.src = objectUrl;
                    preview.style.display = 'block';

                    // Show new image preview and hide current image
                    $('#newImagePreview').show();
                    $('#currentImagePreview').hide();
                    $('#previewNew').show();
                    $('#noNewPreview').hide();
                    $('#currentImage').hide();
                    $('#noCurrentPreview').hide();

                    // Clean up memory once loaded
                    preview.onload = () => URL.revokeObjectURL(objectUrl);
                } else {
                    // No file? Hide preview
                    preview.style.display = 'none';
                    preview.src = '#';
                    $('#newImagePreview').hide();
                    $('#previewNew').hide();
                    $('#noNewPreview').hide();
                }
            });
            }

            $('#addProfileModal').on('hidden.bs.modal', function() {
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open');
                $('body').css('overflow', 'auto');
            });

            document.addEventListener("DOMContentLoaded", () => {
                const icon = document.getElementById("add-profile-icon");

                if (icon) {
                    icon.addEventListener("click", () => {
                        new bootstrap.Modal(document.getElementById('addProfileModal')).show();
                    });
                }
            });
            const imageInput = document.getElementById('uploadFile');
            const preview = document.getElementById('preview');

            if (imageInput) {
            imageInput.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }

                    reader.readAsDataURL(file);
                } else {
                    preview.src = '#';
                    preview.style.display = 'none';
                }
            });
            }

            const fileInput = document.getElementById('uploadFile');
            const previewImg = document.getElementById('stateIcon');
            const noPreviewText = document.getElementById('noPreview');

            if (fileInput) {
            fileInput.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (file && file.type.startsWith('image/')) {
                    const url = URL.createObjectURL(file);

                    previewImg.src = url;
                    previewImg.style.display = 'block';
                    noPreviewText.style.display = 'none';

                    previewImg.onload = () => URL.revokeObjectURL(url);
                } else {
                    previewImg.style.display = 'none';
                    noPreviewText.style.display = 'block';
                    previewImg.src = '';
                }
            });
            }

            // Code to show and hide EndTermDate date picker on click of checkbox
            const termEndDate = document.getElementById('termEndDate');
            const dateContainer = document.getElementById('datePickerContainer');

            if (termEndDate && dateContainer) {
            termEndDate.addEventListener('change', () => {
                dateContainer.style.display = termEndDate.checked ? 'block' : 'none';
            });
            }


            // Code to handle toggle of Active and Inactive button
            const visibleToggle = document.getElementById('visibleToggle');
            const label = document.getElementById('statusLabel');

            if (visibleToggle && label) {
            visibleToggle.addEventListener('change', () => {
                label.textContent = visibleToggle.checked ? 'Active' : 'Inactive';
            });
            }


            // Ajax Code to update the existing CM Profile
            //////////////////////////////////////////////////////////////////////////////////////////////
            const _URL = window.URL || window.webkitURL;

            $('#saveCMProfileForm').on('submit', function(e) {
                e.preventDefault();
                const fileInput = document.getElementById('uploadFile');
                const file = fileInput.files[0];
                const preview = document.getElementById('preview');

                // This if condition run when the preview and user didn't selected a new file
                if (!file && !preview) {
                    // Validate image existence
                    if (!file) {
                        Swal.fire('Oops', 'Please upload an image.', 'warning');
                        return;
                    }

                    // Validate file type
                    if (!file.type.startsWith('image/')) {
                        Swal.fire('Oops', 'The file must be an image (jpg/png/jpeg).', 'error');
                        fileInput.value = '';
                        return;
                    }

                    // Validate file size
                    const sizeKB = file.size / 1024;
                    if (sizeKB > 50) {
                        Swal.fire('Oops', 'Image must be 50 KB or less.', 'error');
                        fileInput.value = '';
                        return;
                    }

                    // Validate dimensions
                    const img = new Image();
                    const objectUrl = _URL.createObjectURL(file);

                    const {
                        width,
                        height
                    } = img;

                    // Check square ratio
                    if (width !== height) {
                        Swal.fire('Oops', 'Image must be square (width and height equal).', 'error');
                        fileInput.value = '';
                        return;
                    }

                    // Check maximum dimension
                    if (width > 400 || height > 400) {
                        Swal.fire('Oops', 'Image dimensions must be 400×400 px or smaller.', 'error');
                        fileInput.value = '';
                        return;
                    }

                    // At this point: square and ≤400px
                    updateExistingCMProfileAjax();
                    img.onerror = () => {
                        Swal.fire('Oops', 'Invalid image file.', 'error');
                        fileInput.value = '';
                        _URL.revokeObjectURL(objectUrl);
                    };

                    img.src = objectUrl;
                }
                // This condition execute when Image is already uploaded and user tries to upload the new image
                else if (file && preview) {
                    // Validate file type
                    if (!file.type.startsWith('image/')) {
                        Swal.fire('Oops', 'The file must be an image (jpg/png/jpeg).', 'error');
                        fileInput.value = '';
                        return;
                    }

                    // Validate file size
                    const sizeKB = file.size / 1024;
                    if (sizeKB > 50) {
                        Swal.fire('Oops', 'Image must be 50 KB or less.', 'error');
                        fileInput.value = '';
                        return;
                    }

                    // Validate dimensions
                    const img = new Image();
                    const objectUrl = _URL.createObjectURL(file);

                    const {
                        width,
                        height
                    } = img;

                    // Check square ratio
                    if (width !== height) {
                        Swal.fire('Oops', 'Image must be square (width and height equal).', 'error');
                        fileInput.value = '';
                        return;
                    }

                    // Check maximum dimension
                    if (width > 400 || height > 400) {
                        Swal.fire('Oops', 'Image dimensions must be 400×400 px or smaller.', 'error');
                        fileInput.value = '';
                        return;
                    }

                    // At this point: square and ≤400px
                    updateExistingCMProfileAjax();
                    img.onerror = () => {
                        Swal.fire('Oops', 'Invalid image file.', 'error');
                        fileInput.value = '';
                        _URL.revokeObjectURL(objectUrl);
                    };

                    img.src = objectUrl;
                } else {
                    updateExistingCMProfileAjax();
                }
            });

            // This method will be called when user tries to update the existing CM profile
            function updateExistingCMProfileAjax() {
                const form = document.getElementById('saveCMProfileForm');
                const formData = new FormData(form);

                Swal.fire({
                    title: 'Uploading...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading(),
                });

                $.ajax({
                    url: form.action,
                    method: form.method,
                    data: formData,
                    processData: false,
                    contentType: false,
                    success(response, textStatus, xhr) {
                        if (xhr.status === 200 && response.status === true) {
                            Swal.fire('Success', response.message || 'Profile updated successfully!', 'success')
                                .then((result) => {
                                    if (result.isConfirmed) {
                                        window.location.reload();
                                    }
                                });
                        } else {
                            Swal.fire('Warning', response.message || 'Unexpected response from server.', 'warning');
                        }
                    },
                    error(xhr) {
                        let errorMessage = 'An error occurred. Please try again.';

                        if (xhr.status === 422) {
                            // Validation errors
                            const errors = xhr.responseJSON?.errors;
                            if (errors) {
                                const errorMessages = Object.values(errors).flat();
                                errorMessage = errorMessages.join('<br>');
                            }
                            Swal.fire('Validation Error', errorMessage, 'error');
                        } else if (xhr.status === 500) {
                            errorMessage = 'Internal server error. Please try again later.';
                            Swal.fire('Server Error', errorMessage, 'error');
                        } else {
                            Swal.fire('Error', errorMessage, 'error');
                        }
                    }
                });
            }

            // This method will be called when user tries to add a new entry of CM in the database
            function addNewCMProfileAjax() {
                const form = document.getElementById('saveNewCMProfileForm');
                const formData = new FormData(form);

                // Validate profile type and designation for add mode
                const profileType = document.getElementById('new_profile_type').value;
                if (!profileType) {
                    Swal.fire('Validation Error', 'Please select a profile type.', 'error');
                    return;
                }

                const designationEn = document.getElementById('new_designation_en').value.trim();
                const designationHi = document.getElementById('new_designation_hi').value.trim();
                if (!designationEn) {
                    Swal.fire('Validation Error', 'Please enter designation in English.', 'error');
                    return;
                }
                if (!designationHi) {
                    Swal.fire('Validation Error', 'Please enter designation in Hindi.', 'error');
                    return;
                }

                Swal.fire({
                    title: 'Uploading...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading(),
                });

                // Use saveNewCMProfile route for modal submissions
                const url = '{{ route('saveNewCMProfile') }}';

                $.ajax({
                    type: 'POST',
                    url: url,
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('input[name="_token"]').val() // CSRF token
                    },
                    success(response, textStatus, xhr) {
                        if (xhr.status === 200 && response.status === true) {
                            Swal.fire('Success', response.message || 'Profile saved successfully!', 'success')
                                .then((result) => {
                                    if (result.isConfirmed) {
                                        $('#addProfileModal').modal('hide');
                                        $('.modal-backdrop').remove();
                                        window.location.reload();
                                    }
                                });
                        } else {
                            Swal.fire('Unexpected', `Server responded with status ${xhr.status} or failure flag.`,
                                'warning');
                        }
                    },
                    error(xhr) {
                        let errorMessage = 'An error occurred. Please try again.';

                        if (xhr.status === 422) {
                            // Validation errors
                            const errors = xhr.responseJSON?.errors;
                            if (errors) {
                                const errorMessages = Object.values(errors).flat();
                                errorMessage = errorMessages.join('<br>');
                            }
                            Swal.fire('Validation Error', errorMessage, 'error');
                        } else if (xhr.status === 500) {
                            errorMessage = 'Internal server error. Please try again later.';
                            Swal.fire('Server Error', errorMessage, 'error');
                        } else {
                            Swal.fire('Error', errorMessage, 'error');
                        }
                    }
                });
            }
        </script>
    @endsection
