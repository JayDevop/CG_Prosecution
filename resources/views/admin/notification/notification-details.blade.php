@extends('admin.layouts.stateDashboardLayout')
@section('title', $title)

@section('styles')

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="{{ asset('admin-assets/css/jquery.dataTables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/libs/daterangepicker/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/css/plugins/summernote/summernote-lite.min.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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

        .modal-header {
            box-shadow: 0 0 12px -6px rgba(0, 0, 0, 0.3);
        }

        .table-light {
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
            border-style: solid;
            border-width: 0;
            border-color: #cfd4e1;
            text-align: center;
        }

        .link-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            justify-items: center;
            flex-direction: column;
            width: 36px;
            height: 36px;
            background-color: #17a2b8;
            color: #fff;
            border-radius: 50%;
            text-decoration: none;
            transition: background-color 0.25s, transform 0.2s;
        }

        .link-btn:hover {
            background-color: #138496;
            transform: scale(1.1);
        }

        .link-btn i {
            font-size: 1rem;
        }

        .btn-url {
            display: flex;
            align-items: center;
            justify-content: center;
            justify-items: center;
            flex-direction: column;
        }

        /* Truncated cell styling */
        .truncate-cell {
            max-width: 360px;
            text-align: left;
            margin: 0 auto;
        }

        .truncate-text {
            display: inline;
        }

        /* --- Make EDIT modal comfortably scrollable with sticky footer --- */
        #scroll-long-outer-modal .modal-dialog.modal-xl {
            max-width: 1140px;
        }


        #scroll-long-outer-modal .modal-body {
            overflow: auto;
            padding-bottom: 12px;
        }

        /* keep validation messages tight */
        .text-danger.small {
            display: block;
            min-height: 18px;
        }

        #scroll-long-outer-modal .add-child-modal .modal-body {
            max-height: 100vh;
            /* limit height to 70% of viewport */
            overflow-y: auto;
            /* enable vertical scroll */
        }

        .note-toolbar i {
            color: #494747;
        }

        #scroll-long-outer-modal .modal-header,
        #scroll-long-outer-modal .modal-footer {
            flex: 0 0 auto;
            /* fixed header/footer */
        }

        #scroll-long-outer-modal .modal-body {
            flex: 1 1 auto;
            /* take remaining space */
            min-height: 0;
            /* critical for flex children to allow overflow */
            overflow: auto;
            /* scroll *only* the body */
            -webkit-overflow-scrolling: touch;
        }

        /* EDIT MODAL — header/footer fixed, center scrolls */
        #scroll-long-outer-modal .modal-dialog.modal-xl {
            max-width: 1140px;
            height: calc(100% - var(--bs-modal-margin)*2);
            /* fill viewport minus modal margins */
        }

        #scroll-long-outer-modal .modal-content {
            display: flex !important;
            flex-direction: column;
            height: 100%;
            /* fill the dialog's height */
            max-height: none !important;
            /* clear previous 90/92vh caps */
        }

        #scroll-long-outer-modal .modal-header,
        #scroll-long-outer-modal .modal-footer {
            flex: 0 0 auto;
        }

        #scroll-long-outer-modal .modal-footer {
            position: static !important;
            /* no sticky, prevents overlap */
            box-shadow: none;
            /* optional: remove shadow */
        }

        #scroll-long-outer-modal .modal-body {
            flex: 1 1 auto;
            min-height: 0;
            overflow: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* (Optional) If Summernote area grows too tall, keep it comfy inside modal */
        #scroll-long-outer-modal .note-editor.note-frame {
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        #scroll-long-outer-modal .note-editing-area {
            flex: 1 1 auto;
            min-height: 0;
        }

        #scroll-long-outer-modal .note-editable {
            overflow: auto;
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

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                                    <h5 class="card-title mb-1 mb-md-0">Notifications List</h5>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#add-child-modal">
                                        Add notification
                                    </button>
                                </div>
                            </div>
                            <!-- end card header -->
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
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif
                                <div class="table-responsive table-card mt-3 mb-1">
                                    <table id="col_render_view_notification"
                                        class="table dt-responsive nowrap table-striped align-middle table-bordered"
                                        style="border-collapse: collapse!important;">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="text-center-heading">S.No</th>
                                                <th class="text-center-heading">Heading (Eng)</th>
                                                <th class="text-center-heading">Heading (हिंदी)</th>
                                                <th class="text-center-heading">Description (Eng)</th>
                                                <th class="text-center-heading">Description (हिंदी)</th>
                                                <th class="text-center-heading">URL/File</th>
                                                <th class="text-center-heading">Added By</th>
                                                <th class="text-center-heading">Created Date</th>
                                                <th class="text-center-heading">Published Date</th>
                                                <th class="text-center-heading">Publish Status</th>
                                                <th class="text-center-heading">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (!empty($notificationDetails) && count($notificationDetails) > 0)
                                                @foreach ($notificationDetails as $notification)
                                                    @php
                                                        $descEnHtml = $notification->description_en
                                                            ? html_entity_decode($notification->description_en)
                                                            : '';
                                                        $descHiHtml = $notification->description_hi
                                                            ? html_entity_decode($notification->description_hi)
                                                            : '';
                                                        $descEnPlain = $descEnHtml ? strip_tags($descEnHtml) : '';
                                                        $descHiPlain = $descHiHtml ? strip_tags($descHiHtml) : '';

                                                        $limit = 100;

                                                        $headingEnFull = $notification->heading_en ?? '';
                                                        $headingHiFull = $notification->heading_hi ?? '';

                                                        $headingEnShort = \Illuminate\Support\Str::limit(
                                                            $headingEnFull,
                                                            $limit,
                                                        );
                                                        $headingHiShort = \Illuminate\Support\Str::limit(
                                                            $headingHiFull,
                                                            $limit,
                                                        );
                                                        $descEnShort = \Illuminate\Support\Str::limit(
                                                            $descEnPlain,
                                                            $limit,
                                                        );
                                                        $descHiShort = \Illuminate\Support\Str::limit(
                                                            $descHiPlain,
                                                            $limit,
                                                        );

                                                        $dataHeadingEn = e($headingEnFull);
                                                        $dataHeadingHi = e($headingHiFull);
                                                        $dataDescEnB64 = base64_encode($descEnHtml);
                                                        $dataDescHiB64 = base64_encode($descHiHtml);
                                                    @endphp
                                                    <tr>
                                                        <td>
                                                            <div class="table-cell-position-center">
                                                                {{ $loop->iteration }}
                                                            </div>
                                                        </td>

                                                        <td>
                                                            <div class="table-cell-position-center truncate-cell"><span
                                                                    class="truncate-text">{{ $headingEnShort }}</span></div>
                                                        </td>
                                                        <td>
                                                            <div class="table-cell-position-center truncate-cell"><span
                                                                    class="truncate-text">{{ $headingHiShort }}</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="table-cell-position-center truncate-cell"><span
                                                                    class="truncate-text">{{ $descEnShort ?: '-' }}</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="table-cell-position-center truncate-cell"><span
                                                                    class="truncate-text">{{ $descHiShort ?: '-' }}</span>
                                                            </div>
                                                        </td>

                                                        <td>
                                                            <div class="table-cell-position-center">
                                                                <div class="btn-url">
                                                                    @if (!empty($notification->url))
                                                                        {{-- Show URL link --}}
                                                                        <a class="link-btn" href="{{ $notification->url }}"
                                                                            target="_blank" aria-label="Open link">
                                                                            <i class="ri-external-link-line"
                                                                                aria-hidden="true"></i>
                                                                        </a>
                                                                    @elseif (!empty($notification->files_and_docs))
                                                                        {{-- Show File Download --}}
                                                                        <a tooltip="download file"
                                                                            href="{{ route('admin.downloadFile', base64_encode($notification->files_and_docs)) }}"
                                                                            class="link-btn">
                                                                            <i class="ri-download-fill"></i>
                                                                        </a>

                                                                        @php
                                                                            if (!function_exists('formatFileSize')) {
                                                                                function formatFileSize($bytes)
                                                                                {
                                                                                    $bytes = (int) $bytes;
                                                                                    if ($bytes >= 1048576) {
                                                                                        return number_format(
                                                                                            $bytes / 1048576,
                                                                                            2,
                                                                                        ) . ' MB';
                                                                                    } elseif ($bytes >= 1024) {
                                                                                        return number_format(
                                                                                            $bytes / 1024,
                                                                                            2,
                                                                                        ) . ' KB';
                                                                                    } elseif ($bytes > 1) {
                                                                                        return $bytes . ' bytes';
                                                                                    } elseif ($bytes === 1) {
                                                                                        return '1 byte';
                                                                                    }
                                                                                    return '0 bytes';
                                                                                }
                                                                            }
                                                                        @endphp

                                                                        <small>
                                                                            {{ $notification->file_type }} file
                                                                            ({{ formatFileSize(($notification->file_size ?? 0) * 1024) }})
                                                                        </small>
                                                                    @else
                                                                        {{-- Nothing available --}}
                                                                        <small class="text-muted">No link or file
                                                                            available</small>
                                                                    @endif

                                                                </div>
                                                            </div>
                                                        </td>

                                                        <td>
                                                            <div class="table-cell-position-center">
                                                                <div class="user-badges">
                                                                    <span
                                                                        class="badge bg-primary">{{ $notification->user_code }}</span>
                                                                </div>
                                                            </div>
                                                        </td>

                                                        <td>
                                                            <div class="table-cell-position-center ">
                                                                <div class="calendar-badge">
                                                                    <time datetime="{{ $notification->create_datetime }}">
                                                                        <span
                                                                            class="day">{{ \Carbon\Carbon::parse($notification->create_datetime)->format('d') }}</span>
                                                                        <span
                                                                            class="month">{{ \Carbon\Carbon::parse($notification->create_datetime)->format('M') }}</span>
                                                                        <span
                                                                            class="year">{{ \Carbon\Carbon::parse($notification->create_datetime)->format('Y') }}</span>
                                                                    </time>
                                                                </div>
                                                            </div>
                                                        </td>

                                                        <td>
                                                            <div class="table-cell-position-center ">
                                                                <div class="calendar-badge">
                                                                    <time datetime="{{ $notification->publish_date }}">
                                                                        <span
                                                                            class="day">{{ \Carbon\Carbon::parse($notification->publish_date)->format('d') }}</span>
                                                                        <span
                                                                            class="month">{{ \Carbon\Carbon::parse($notification->publish_date)->format('M') }}</span>
                                                                        <span
                                                                            class="year">{{ \Carbon\Carbon::parse($notification->publish_date)->format('Y') }}</span>
                                                                    </time>
                                                                </div>
                                                            </div>
                                                        </td>

                                                        <td>
                                                            @php
                                                                $detailId = $notification->id;
                                                                $isPublished =
                                                                    ($notification->is_published ?? 'N') === 'Y';
                                                                $iconClass = $isPublished
                                                                    ? 'ri-checkbox-circle-fill text-success'
                                                                    : 'ri-close-circle-fill text-danger';
                                                                $titleText = $isPublished ? 'Published' : 'Unpublished';
                                                                $nextState = $isPublished ? 'N' : 'Y';
                                                                $toggleUrl = route('admin.toggleNotificationPublish', [
                                                                    'id' => $detailId,
                                                                ]);
                                                            @endphp
                                                            <div class="table-cell-position-center">
                                                                <a href="#" class="toggle-publish"
                                                                    data-id="{{ $detailId }}"
                                                                    data-state="{{ $nextState }}"
                                                                    data-current="{{ $isPublished ? 'Y' : 'N' }}"
                                                                    data-url="{{ $toggleUrl }}"
                                                                    title="{{ $titleText }}">
                                                                    <i class="{{ $iconClass }}"
                                                                        style="font-size:20px;"></i>
                                                                </a>
                                                            </div>
                                                        </td>

                                                        <td>
                                                            <div class="table-action-cell-position-center"
                                                                style="display:flex;flex-direction:column;gap:6px;align-items:center;">
                                                                <!-- Edit -->
                                                                <button type="button" title="Edit"
                                                                    name="notification_id" class="btn btn-sm btn-warning"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#scroll-long-outer-modal"
                                                                    data-id="{{ $notification->notification_id }}"
                                                                    data-title="{{ $notification->title_en }}"
                                                                    data-heading-en="{{ $notification->heading_en }}"
                                                                    data-heading-hi="{{ $notification->heading_hi }}"
                                                                    data-description-en="{{ $notification->description_en }}"
                                                                    data-description-hi="{{ $notification->description_hi }}"
                                                                    data-url="{{ $notification->url }}"
                                                                    data-selected-id="{{ $notification->id }}"
                                                                    data-file-upload="{{ $notification->files_and_docs }}">
                                                                    <i class="ri-edit-fill"></i>
                                                                </button>

                                                                <!-- View -->
                                                                <button type="button"
                                                                    class="btn btn-sm btn-info btn-view" title="View"
                                                                    data-heading-en="{{ $dataHeadingEn }}"
                                                                    data-heading-hi="{{ $dataHeadingHi }}"
                                                                    data-desc-en="{{ $dataDescEnB64 }}"
                                                                    data-desc-hi="{{ $dataDescHiB64 }}">
                                                                    <i class="ri-eye-fill"></i>
                                                                </button>

                                                                <!-- Delete -->
                                                                <button title="Delete" type="button"
                                                                    class="btn btn-sm btn-danger notification_delete"
                                                                    data-url="{{ route('admin.notificationDetails.delete', $notification->id) }}"
                                                                    data-row-id="{{ $notification->id }}"
                                                                    data-notify-id="{{ $notification->notification_id }}"
                                                                    data-file-name="{{ $notification->files_and_docs }}">
                                                                    <i class="ri-delete-bin-fill"></i>
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endif
                                        </tbody>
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

    <!-- VIEW Modal -->
    <div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Notification Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row gy-4">
                        <div class="col-md-6">
                            <h6 class="mb-2">Heading (English)</h6>
                            <div id="viewHeadingEn" class="border rounded p-2 bg-light"></div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="mb-2">Heading (Hindi)</h6>
                            <div id="viewHeadingHi" class="border rounded p-2 bg-light"></div>
                        </div>

                        <div class="col-md-6">
                            <h6 class="mb-2">Description (English)</h6>
                            <div id="viewDescEn" class="border rounded p-3"></div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="mb-2">Description (Hindi)</h6>
                            <div id="viewDescHi" class="border rounded p-3"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="add-child-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Notification</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="childNotificationForm"
                    action="{{ route('admin.saveChildNotification', ['notificationId' => $notificationId]) }}"
                    method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="modal-body">
                        <div id="childClientSummary" class="alert alert-danger d-none"></div>

                        <div class="row gy-3">
                            <div class="col-md-6">
                                <label class="form-label">Heading (English) <span class="redastrick">*</span></label>
                                <textarea class="form-control" id="child_heading_en" name="heading_en" placeholder="Enter Heading in English"
                                    required maxlength="500"></textarea>
                                <small class="char-counter"><span id="child_heading_en_count">0</span>/500</small>
                                <span class="text-danger small" id="child_heading_en_error"></span>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Heading (Hindi) <span class="redastrick">*</span></label>
                                <textarea class="form-control" id="child_heading_hi" name="heading_hi" placeholder="Enter Heading in Hindi" required
                                    maxlength="500"></textarea>
                                <small class="char-counter"><span id="child_heading_hi_count">0</span>/500</small>
                                <span class="text-danger small" id="child_heading_hi_error"></span>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Description (English)</label>
                                <textarea class="form-control" id="child_descr_en" name="description_en" placeholder="Enter Description in English"></textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Description (Hindi)</label>
                                <textarea class="form-control" id="child_descr_hi" name="description_hi" placeholder="Enter Description in Hindi"></textarea>
                            </div>

                            <div class="col-12 mt-2">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="childToggle" id="childUrlRadio"
                                        checked>
                                    <label class="form-check-label" for="childUrlRadio">URL</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="childToggle"
                                        id="childFileRadio">
                                    <label class="form-check-label" for="childFileRadio">File</label>
                                </div>
                            </div>

                            <div class="col-md-8" id="childUrlDiv">
                                <label class="form-label">Enter URL</label>
                                <input class="form-control" type="text" id="child_url" name="url_path"
                                    placeholder="Enter URL" value="">
                                <span class="text-danger small" id="child_url_error"></span>
                            </div>

                            <div class="col-md-8" id="childFileDiv" style="display:none;">
                                <label class="form-label">
                                    Select File
                                    <span class="text-danger" style="font-weight:600;">(Only PDF files, max
                                        8&nbsp;MB)</span>
                                </label>
                                <input class="form-control" type="file" id="child_upload_file" name="upload_file"
                                    accept=".pdf">
                                <span class="text-danger small" id="child_upload_file_error"></span>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Publish Date</label>
                                <input class="form-control" type="datetime-local" id="child_publish_date"
                                    name="publish_date" value="{{ now()->format('Y-m-d\\TH:i') }}"
                                    max="{{ now()->format('Y-m-d\\TH:i') }}" required>
                                <span class="text-danger small" id="child_publish_date_error"></span>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="childSubmitBtn" class="btn btn-success">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- EDIT Modal -->
    <div class="modal fade" id="scroll-long-outer-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        Edit Notification — <span id="notify_title">Notification Title</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="notificationForm" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="notify_id" name="id" value="">
                    <input type="hidden" id="notification_id" name="notification_id" value="">
                    <input type="hidden" id="mode" name="mode" value="url"><!-- 'url' or 'file' -->

                    <div class="modal-body">
                        <div id="editClientSummary" class="alert alert-danger d-none"></div>

                        <div class="row gy-3">
                            <div class="col-md-6">
                                <label class="form-label">Heading (English) <span class="redastrick">*</span></label>
                                <textarea class="form-control" id="heading_en" name="heading_en" maxlength="500" required></textarea>
                                <span class="text-danger small" data-for="heading_en"></span>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Heading (Hindi) <span class="redastrick">*</span></label>
                                <textarea class="form-control" id="heading_hi" name="heading_hi" maxlength="500" required></textarea>
                                <span class="text-danger small" data-for="heading_hi"></span>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Description (English)</label>
                                <textarea class="form-control" id="description_en" name="description_en"></textarea>
                                <span class="text-danger small" data-for="description_en"></span>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Description (Hindi)</label>
                                <textarea class="form-control" id="description_hi" name="description_hi"></textarea>
                                <span class="text-danger small" data-for="description_hi"></span>
                            </div>

                            <!-- Mode: URL or File -->
                            <div class="col-12 mt-2">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="toggleUrlFile" id="urlRadio"
                                        checked>
                                    <label class="form-check-label" for="urlRadio">URL</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="toggleUrlFile" id="fileRadio">
                                    <label class="form-check-label" for="fileRadio">File</label>
                                </div>
                            </div>

                            <!-- URL -->
                            <div class="col-md-8" id="urlDiv">
                                <label class="form-label">Enter URL</label>
                                <input class="form-control" type="text" id="url1" name="url_path"
                                    placeholder="Enter URL">
                                <span class="text-danger small" data-for="url_path"></span>
                            </div>

                            <!-- File -->
                            <div class="col-md-8" id="fileUploadDiv" style="display:none;">
                                <label class="form-label">
                                    Upload PDF (8 MB max)
                                </label>
                                <input class="form-control" type="file" id="uploadFile" name="upload_file"
                                    accept=".pdf">
                                <span class="text-danger small" data-for="upload_file"></span>

                                <!-- Existing file viewer/downloader -->
                                <div id="viewAndDownload" class="mt-2" style="display:none;">
                                    <label class="form-label">Existing File</label>
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="text" class="form-control" id="fileNameDisplay" value=""
                                            readonly>
                                        <a id="fileNameLink" href="#" target="_blank"
                                            class="btn btn-outline-primary btn-sm">
                                            View / Download
                                        </a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-light" data-bs-dismiss="modal" type="button">Cancel</button>
                        <button id="uploadBtn" type="submit" class="btn btn-success">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('scripts')

    <script src="{{ asset('admin-assets/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('admin-assets/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('admin-assets/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('admin-assets/js/buttons.print.min.js') }}"></script>
    <script src="{{ asset('admin-assets/js/jszip.min.js') }}"></script>
    <script src="{{ asset('admin-assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('admin-assets/libs/daterangepicker/daterangepicker.js') }}"></script>
    <script src="{{ asset('admin-assets/js/forms/daterangepicker-init.js') }}"></script>
    <script src="{{ asset('admin-assets/js/summernote/summernote-lite.min.js') }}"></script>

    <script>
        /* ---------- UTIL ---------- */
        function getBaseName(p) {
            return (p || '').split('/').pop().split('\\').pop();
        }

        /* ---------- VIEW modal ---------- */
        $(document).on('click', '.btn-view', function() {
            const headingEn = $(this).data('heading-en') || '';
            const headingHi = $(this).data('heading-hi') || '';
            const descEnB64 = $(this).data('desc-en') || '';
            const descHiB64 = $(this).data('desc-hi') || '';
            let descEnHtml = '',
                descHiHtml = '';
            try {
                descEnHtml = descEnB64 ? atob(descEnB64) : '';
            } catch (e) {}
            try {
                descHiHtml = descHiB64 ? atob(descHiB64) : '';
            } catch (e) {}

            $('#viewHeadingEn').text(headingEn || '-');
            $('#viewHeadingHi').text(headingHi || '-');
            $('#viewDescEn').html(descEnHtml || '<em>-</em>');
            $('#viewDescHi').html(descHiHtml || '<em>-</em>');

            new bootstrap.Modal(document.getElementById('viewModal')).show();
        });

        /* ---------- Publish toggle ---------- */
        $(document).on('click', '.toggle-publish', function(e) {
            e.preventDefault();
            const el = $(this);
            const url = el.data('url');
            const newState = el.data('state');

            Swal.fire({
                title: 'Are you sure?',
                text: `Do you want to ${newState === 'Y' ? 'publish' : 'unpublish'} this record?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No'
            }).then((result) => {
                if (!result.isConfirmed) return;

                $.ajax({
                    url,
                    type: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        is_published: newState
                    },
                    success: function() {
                        Swal.fire('Done', 'Publish status updated', 'success').then(() =>
                            location.reload());
                    },
                    error: function(xhr) {
                        Swal.fire('Error', xhr.status === 419 ?
                            'Session expired. Refresh and try again.' :
                            'Could not update status.', 'error');
                    }
                });
            });
        });

        /* ---------- Delete ---------- */
        $(document).on('click', '.notification_delete', function() {
            const $row = $(this).closest('tr');
            const url = $(this).data('url');

            Swal.fire({
                title: 'Delete this notification?',
                text: 'This will mark it as deleted.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete'
            }).then((res) => {
                if (!res.isConfirmed) return;
                $.ajax({
                    url,
                    type: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(resp) {
                        Swal.fire('Deleted', resp.message || 'Record deleted.', 'success')
                            .then(() => {
                                $row.fadeOut(200, () => $row.remove());
                            });
                    },
                    error: function(xhr) {
                        const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr
                            .responseJSON.message : 'Failed to delete.';
                        Swal.fire('Error', msg, 'error');
                    }
                });
            });
        });

        /* ---------- CHILD form ---------- */
        $('#child_descr_en').summernote({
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
                ['height', ['height']]
            ]
        });
        $('#child_descr_hi').summernote({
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
                ['height', ['height']]
            ]
        });

        function toggleChildUrlFile() {
            const urlMode = $('#childUrlRadio').is(':checked');
            $('#childUrlDiv').toggle(urlMode);
            $('#childFileDiv').toggle(!urlMode);
            if (urlMode) {
                $('#child_upload_file').val('').removeClass('is-invalid');
                $('#child_upload_file_error').text('');
            } else {
                $('#child_url').val('').removeClass('is-invalid');
                $('#child_url_error').text('');
            }
        }
        $('#childUrlRadio,#childFileRadio').on('change', toggleChildUrlFile);
        toggleChildUrlFile();

        $('#child_upload_file').on('change', function() {
            const file = this.files[0];
            const err = $('#child_upload_file_error');
            err.text('');
            $(this).removeClass('is-invalid');
            if (!file) return;
            const ext = (file.name.split('.').pop() || '').toLowerCase();
            if (ext !== 'pdf') {
                err.text('Only PDF files are allowed.');
                $(this).addClass('is-invalid');
                this.value = '';
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                err.text('File size must not exceed 5 MB.');
                $(this).addClass('is-invalid');
                this.value = '';
            }
        });

        function bindChildCounter(id, countId, errId) {
            const el = document.getElementById(id);
            if (!el) return;
            const max = 500;
            const update = () => {
                let v = el.value || '';
                if (v.length > max) {
                    el.value = v.substring(0, max);
                    v = el.value;
                }
                document.getElementById(countId).textContent = String(v.length);
                $('#' + id).removeClass('is-invalid');
                $('#' + errId).text('');
            };
            update();
            el.addEventListener('input', update);
        }
        bindChildCounter('child_heading_en', 'child_heading_en_count', 'child_heading_en_error');
        bindChildCounter('child_heading_hi', 'child_heading_hi_count', 'child_heading_hi_error');

        $('#child_url').on('input', () => {
            $('#child_url_error').text('');
            $('#child_url').removeClass('is-invalid');
        });

        $('#child_publish_date').on('change', function() {
            const err = $('#child_publish_date_error');
            err.text('');
            $(this).removeClass('is-invalid');
            const picked = new Date(this.value),
                now = new Date();
            if (picked > now) {
                err.text('Publish Date cannot be in the future.');
                $(this).addClass('is-invalid');
                this.value = new Date(Math.min(picked, now)).toISOString().slice(0, 16);
            }
        });

        $('#childNotificationForm').on('submit', function(e) {
            e.preventDefault();
            const $summary = $('#childClientSummary').addClass('d-none').empty();
            const errors = [];
            let first = null;
            const hEn = $('#child_heading_en').val().trim(),
                hHi = $('#child_heading_hi').val().trim();
            const urlMode = $('#childUrlRadio').is(':checked');
            const urlVal = ($('#child_url').val() || '').trim();
            const fileObj = $('#child_upload_file').get(0).files[0];
            $('#child_heading_en_error,#child_heading_hi_error,#child_url_error,#child_upload_file_error').text('');
            $('#child_heading_en,#child_heading_hi,#child_url,#child_upload_file').removeClass('is-invalid');

            if (!hEn) {
                $('#child_heading_en_error').text('This field is required.');
                $('#child_heading_en').addClass('is-invalid');
                errors.push('Heading (English) is required.');
                first = first || '#child_heading_en';
            }
            if (!hHi) {
                $('#child_heading_hi_error').text('This field is required.');
                $('#child_heading_hi').addClass('is-invalid');
                errors.push('Heading (Hindi) is required.');
                first = first || '#child_heading_hi';
            }
            if (hEn.length > 500) {
                $('#child_heading_en_error').text('Maximum 500 characters allowed.');
                $('#child_heading_en').addClass('is-invalid');
                errors.push('Heading (English) ≤ 500.');
                first = first || '#child_heading_en';
            }
            if (hHi.length > 500) {
                $('#child_heading_hi_error').text('Maximum 500 characters allowed.');
                $('#child_heading_hi').addClass('is-invalid');
                errors.push('Heading (Hindi) ≤ 500.');
                first = first || '#child_heading_hi';
            }

            if (urlMode) {
                if (!urlVal) {
                    $('#child_url_error').text('URL is required.');
                    $('#child_url').addClass('is-invalid');
                    errors.push('URL is required.');
                    first = first || '#child_url';
                } else {
                    const re = /^(https?:\/\/)[^\s/$.?#].[^\s]*$/i;
                    if (!re.test(urlVal)) {
                        $('#child_url_error').text(
                            'Please enter a valid URL (must start with http:// or https://).');
                        $('#child_url').addClass('is-invalid');
                        errors.push('URL format is invalid.');
                        first = first || '#child_url';
                    }
                }
            } else {
                if (!fileObj) {
                    $('#child_upload_file_error').text('Please upload a PDF (max 5 MB).');
                    $('#child_upload_file').addClass('is-invalid');
                    errors.push('PDF file required.');
                    first = first || '#child_upload_file';
                } else {
                    const ext = (fileObj.name.split('.').pop() || '').toLowerCase();
                    if (ext !== 'pdf') {
                        $('#child_upload_file_error').text('Only PDF files are allowed.');
                        $('#child_upload_file').addClass('is-invalid');
                        errors.push('Only PDF allowed.');
                        first = first || '#child_upload_file';
                    } else if (fileObj.size > 5 * 1024 * 1024) {
                        $('#child_upload_file_error').text('File size must not exceed 5 MB.');
                        $('#child_upload_file').addClass('is-invalid');
                        errors.push('PDF ≤ 5 MB.');
                        first = first || '#child_upload_file';
                    }
                }
            }

            if (errors.length) {
                $summary.html('<ul style="margin:0;padding-left:18px;">' + errors.map(e => `<li>${e}</li>`).join(
                    '') + '</ul>').removeClass('d-none');
                if (first) {
                    $(first)[0].scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                    $(first).focus();
                }
                return;
            }

            const btn = $('#childSubmitBtn');
            const original = btn.html();
            btn.prop('disabled', true).html('Submitting...');

            const formData = new FormData(this);
            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(resp) {
                    if (resp.status === true || resp.status === 200) {
                        Swal.fire('Success', resp.message ?? 'Notification submitted successfully.',
                                'success')
                            .then(() => {
                                $('#add-child-modal').modal('hide');
                                location.reload();
                            });
                    } else {
                        Swal.fire('Warning', resp.message ?? 'Unexpected issue occurred.', 'warning');
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        const list = '<ul style="margin:0; padding-left:18px;">' + Object.values(xhr
                                .responseJSON.errors).map(arr => `<li>${arr[0]}</li>`).join('') +
                            '</ul>';
                        $summary.html(list).removeClass('d-none');
                    } else {
                        Swal.fire('Failed', 'An error occurred while submitting the form.', 'error');
                    }
                },
                complete: function() {
                    btn.prop('disabled', false).html(original);
                }
            });
        });

        document.getElementById('add-child-modal').addEventListener('hidden.bs.modal', function() {
            const form = document.getElementById('childNotificationForm');
            form.reset();
            $('#child_descr_en').summernote('code', '');
            $('#child_descr_hi').summernote('code', '');
            $('#childClientSummary').addClass('d-none').empty();
            $('.text-danger.small').text('');
            $('#child_heading_en,#child_heading_hi,#child_url,#child_upload_file,#child_publish_date').removeClass(
                'is-invalid');
            $('#child_heading_en_count').text('0');
            $('#child_heading_hi_count').text('0');
            $('#childUrlRadio').prop('checked', true);
            toggleChildUrlFile();
            const nowStr = new Date().toISOString().slice(0, 16);
            $('#child_publish_date').attr('max', nowStr).val(nowStr);
        });

        /* ---------- TABLE ---------- */
        $(function() {
            $('#col_render_new').DataTable?.();
        });

        /* ---------- EDIT form Summernote ---------- */
        $('#description_en').summernote({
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
                ['height', ['height']]
            ]
        });
        $('#description_hi').summernote({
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
                ['height', ['height']]
            ]
        });

        /* ---------- EDIT modal show (prefill) ---------- */
        $('#scroll-long-outer-modal').on('show.bs.modal', function(event) {
            const button = $(event.relatedTarget);
            const notificationId = button.data('id');
            const title = button.data('title') || '';
            const heading_en = button.data('heading-en') || '';
            const heading_hi = button.data('heading-hi') || '';
            const description_en = button.data('description-en') || '';
            const description_hi = button.data('description-hi') || '';
            const url = button.data('url') || '';
            const selectedId = button.data('selected-id');
            const file_upload = button.data('file-upload') || '';

            const modal = $(this);
            // set action to update
            let updateUrl = "{{ route('admin.notificationDetails.update', ['id' => '__ID__']) }}";
            updateUrl = updateUrl.replace('__ID__', selectedId);
            modal.find('#notificationForm').attr('action', updateUrl);

            modal.find('#notification_id').val(notificationId);
            modal.find('#notify_id').val(selectedId);
            modal.find('#heading_en').val(heading_en);
            modal.find('#heading_hi').val(heading_hi);

            $('#description_en').summernote('code', description_en);
            $('#description_hi').summernote('code', description_hi);

            $('#url1').val(url);

            if (file_upload) {
                $('#fileRadio').prop('checked', true);
                $('#urlRadio').prop('checked', false);
                $('#fileUploadDiv').show();
                $('#urlDiv').hide();
                $('#viewAndDownload').show();
                $('#fileNameDisplay').val(getBaseName(file_upload));

                const encoded = btoa(file_upload);
                let downloadUrl = "{{ route('admin.downloadFile', ['filename' => '__FILENAME__']) }}";
                downloadUrl = downloadUrl.replace('__FILENAME__', encoded);
                $('#fileNameLink').attr('href', downloadUrl);

                $('#mode').val('file');
            } else {
                $('#urlRadio').prop('checked', true);
                $('#fileRadio').prop('checked', false);
                $('#urlDiv').show();
                $('#fileUploadDiv').hide();
                $('#viewAndDownload').hide();
                $('#mode').val('url');
            }

            document.getElementById('notify_title').innerText = title || 'Notification Title';
            clearEditErrors();
        });

        /* ---------- EDIT: toggle URL/File ---------- */
        function toggleFileUrlDivSections() {
            if ($('#fileRadio').is(':checked')) {
                $('#fileUploadDiv').show().css('flex-direction', 'column');
                $('#urlDiv').hide();
                $('#mode').val('file');
                clearFieldError('url_path');
                $('#url1').val('');
            } else {
                $('#urlDiv').show();
                $('#fileUploadDiv').hide();
                $('#mode').val('url');
                clearFieldError('upload_file');
                $('#uploadFile').val('');
            }
        }
        $('input[name="toggleUrlFile"]').on('change', toggleFileUrlDivSections);

        /* ---------- EDIT: client-side validation ---------- */
        function clearEditErrors() {
            $('#editClientSummary').addClass('d-none').empty();
            $('#notificationForm .text-danger.small').text('');
            $('#notificationForm .form-control').removeClass('is-invalid');
        }

        function setFieldError(name, msg) {
            $(`#notificationForm [name="${name}"]`).addClass('is-invalid');
            $(`#notificationForm .text-danger.small[data-for="${name}"]`).text(msg);
        }

        function clearFieldError(name) {
            $(`#notificationForm [name="${name}"]`).removeClass('is-invalid');
            $(`#notificationForm .text-danger.small[data-for="${name}"]`).text('');
        }

        function validateEditForm() {
            clearEditErrors();
            const errors = [];
            const hEn = ($('#heading_en').val() || '').trim();
            const hHi = ($('#heading_hi').val() || '').trim();
            const mode = ($('#mode').val() || 'url');
            const urlVal = ($('#url1').val() || '').trim();
            const fileObj = $('#uploadFile').get(0).files[0];
            // headings
            if (!hEn) {
                setFieldError('heading_en', 'Heading (English) cannot be empty');
                errors.push('Heading (English) is required.');
            }
            if (!hHi) {
                setFieldError('heading_hi', 'Heading (Hindi) cannot be empty');
                errors.push('Heading (Hindi) is required.');
            }
            if (hEn.length > 500) {
                setFieldError('heading_en', 'Maximum 500 characters allowed.');
                errors.push('Heading (English) ≤ 500.');
            }
            if (hHi.length > 500) {
                setFieldError('heading_hi', 'Maximum 500 characters allowed.');
                errors.push('Heading (Hindi) ≤ 500.');
            }

            // mode-specific
            if (mode === 'url') {
                if (!urlVal) {
                    setFieldError('url_path', 'URL is required (or switch to File).');
                    errors.push('URL is required when URL mode is selected.');
                } else {
                    const re = /^(https?:\/\/)[^\s/$.?#].[^\s]*$/i;
                    if (!re.test(urlVal)) {
                        setFieldError('url_path', 'Please enter a valid URL (must start with http:// or https://).');
                        errors.push('Invalid URL format.');
                    }
                }
            } else { // file mode
                // accept either an existing file OR a new upload; if no existing shown, require new file
                const hasExisting = ($('#fileNameDisplay').val() || '').trim() !== '';
                if (!fileObj && !hasExisting) {
                    setFieldError('upload_file', 'Please upload a PDF (max 5 MB) or switch to URL.');
                    errors.push('PDF file is required in File mode.');
                }
                if (fileObj) {
                    const ext = (fileObj.name.split('.').pop() || '').toLowerCase();
                    if (ext !== 'pdf') {
                        setFieldError('upload_file', 'Only PDF files are allowed.');
                        errors.push('Only PDF allowed.');
                    } else if (fileObj.size > 5 * 1024 * 1024) {
                        setFieldError('upload_file', 'File size must not exceed 5 MB.');
                        errors.push('PDF ≤ 5 MB.');
                    }
                }
            }

            if (errors.length) {
                $('#editClientSummary').html('<ul style="margin:0;padding-left:18px;">' + errors.map(e => `<li>${e}</li>`)
                    .join('') + '</ul>').removeClass('d-none');
                // focus first invalid
                const firstInvalid = $('#notificationForm .is-invalid').first();
                if (firstInvalid.length) {
                    firstInvalid[0].scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                    firstInvalid.trigger('focus');
                }
                return false;
            }
            return true;
        }

        $('#uploadBtn').prop('disabled', false);

        /* ---------- EDIT: submit with validation ---------- */
        $('#notificationForm').on('submit', function(e) {
            e.preventDefault();
            if (!validateEditForm()) return;

            const btn = $('#uploadBtn');
            const original = btn.html();
            btn.prop('disabled', true).html('Updating...');

            const formData = new FormData(this);
            formData.set('description_en', $('#description_en').summernote('code'));
            formData.set('description_hi', $('#description_hi').summernote('code'));

            $.ajax({
                type: 'POST',
                url: $(this).attr('action'),
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    if (response.status === 'success') {
                        Swal.fire('Success!', response.message || 'Notification updated successfully.',
                                'success')
                            .then(() => {
                                $('#scroll-long-outer-modal').modal('hide');
                                $('#notificationForm')[0].reset();
                                location.reload();
                            });
                    } else {
                        Swal.fire('Warning', response.message || 'Unexpected issue occurred.',
                            'warning');
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        const errs = xhr.responseJSON.errors;
                        const list = [];
                        Object.keys(errs).forEach(k => {
                            setFieldError(k, errs[k][0]);
                            list.push(errs[k][0]);
                        });
                        if (list.length) {
                            $('#editClientSummary').html('<ul style="margin:0;padding-left:18px;">' +
                                list.map(e => `<li>${e}</li>`).join('') + '</ul>').removeClass(
                                'd-none');
                        }
                    } else {
                        Swal.fire('Failed', 'An unexpected error occurred. Please try again.', 'error');
                    }
                },
                complete: function() {
                    btn.prop('disabled', false).html(original);
                }
            });
        });

        /* ---------- reset EDIT form on close ---------- */
        document.getElementById('scroll-long-outer-modal').addEventListener('hidden.bs.modal', function() {
            const form = document.getElementById('notificationForm');
            form.reset();
            $('#description_en').summernote('code', '');
            $('#description_hi').summernote('code', '');
            $('#notify_title').text('Notification Title');
            $('#urlDiv').show();
            $('#fileUploadDiv').hide();
            $('#viewAndDownload').hide();
            $('#urlRadio').prop('checked', true);
            $('#mode').val('url');
            clearEditErrors();
        });
    </script>
@endsection
