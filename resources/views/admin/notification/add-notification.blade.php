@extends('admin.layouts.stateDashboardLayout')
@section('title', '')

@section('styles')
    <link rel="stylesheet" href="{{ asset('admin-assets/css/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/css/plugins/summernote/summernote-lite.min.css') }}">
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

        .modal-footer {
            box-shadow: 0 0 12px -6px rgba(0, 0, 0, 0.3);
        }

        .table-light {
            --vz-table-color: #fff;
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

        .note-toolbar i {
            color: #494747;
        }

        /* Fullscreen overlay */
        #loadingOverlay {
            position: fixed;
            top: 50%;
            left: 50%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.8);
            z-index: 9999;
            display: none;
            justify-content: center;
            align-items: center;
            transform: translate(-50%, -50%);
        }

        .spinner {
            border: 8px solid #f3f3f3;
            border-top: 8px solid #3498db;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg)
            }

            100% {
                transform: rotate(360deg)
            }
        }

        .text-danger.small {
            display: block;
            margin-top: 4px;
            font-size: 12px;
        }

        .char-counter {
            font-size: 12px;
            color: #667085;
            display: block;
            margin-top: 4px;
        }

        .is-invalid {
            border-color: #dc3545 !important;
        }
    </style>
@endsection

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <!-- Loading Overlay -->
                <div id="loadingOverlay">
                    <div class="spinner"></div>
                </div>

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
                                <h4 class="card-title mb-0 flex-grow-1">Add Notification</h4>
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
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif

                                <div id="clientSummary" class="alert alert-danger d-none"></div>

                                <form action="{{ route('admin.saveNotification') }}" id="notificationForm" method="post"
                                    enctype="multipart/form-data">
                                    <div class="row gy-2">
                                        @csrf
                                        <div class="row">
                                            <div class="col-xxl-6 col-md-6">
                                                <div>
                                                    <label for="type" class="form-label">Select Notification Type <span
                                                            class="redastrick">*</span></label>
                                                    <select class="form-select mb-3" id="type" name="type" required>
                                                        <option value="" selected disabled>Select Type </option>
                                                        @foreach ($notificationtypes as $types)
                                                            <option value="{{ $types->id . '_' . $types->type_en }}">
                                                                {{ $types->type_en }}&nbsp;({{ $types->type_hi }})</option>
                                                        @endforeach
                                                    </select>
                                                    <span class="text-danger small" id="type_error"></span>
                                                    @error('type')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                                <div class="col-xxl-6 col-md-6" id="subcategoryRow" style="display: none;">
                                                    <label for="subcategory" class="form-label">Select Sub Category <span
                                                            class="redastrick">*</span></label>
                                                    <select class="form-select mb-3" id="subcategory" name="subcategory">
                                                        <option value="" selected disabled>Select Sub Category
                                                        </option>
                                                        {{-- subcategories will be loaded dynamically --}}
                                                    </select>
                                                    <span class="text-danger small" id="subcategory_error"></span>
                                                </div>
                                        </div>

                                        <div class="row">
                                            <div class="row">
                                                <div class="col-xxl-6 col-md-6">
                                                    <div>
                                                        <label for="title_en" class="form-label">Notification Title
                                                            (English)
                                                            <span class="redastrick">*</span></label>
                                                        <textarea class="form-control" id="title_en" name="title_en" placeholder="Enter Notification Title in English" required
                                                            maxlength="500"></textarea>
                                                        <small class="char-counter"><span
                                                                id="title_en_count">0</span>/500</small>
                                                        <span class="text-danger small" id="title_en_error"></span>
                                                    </div>
                                                </div>
                                                <div class="col-xxl-6 col-md-6">
                                                    <div>
                                                        <label for="title_hi" class="form-label">Notification Title (Hindi)
                                                            <span class="redastrick">*</span></label>
                                                        <textarea class="form-control" id="title_hi" name="title_hi" placeholder="Enter Notification Title in Hindi" required
                                                            maxlength="500"></textarea>
                                                        <small class="char-counter"><span
                                                                id="title_hi_count">0</span>/500</small>
                                                        <span class="text-danger small" id="title_hi_error"></span>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row mt-3">
                                            <div class="col-xxl-6 col-md-6">
                                                <div>
                                                    <label for="descr_en" class="form-label">Description (English)</label>
                                                    <textarea class="form-control" id="descr_en" name="descr_en" placeholder="Enter Description in English"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-xxl-6 col-md-6">
                                                <div>
                                                    <label for="descr_hi" class="form-label">Description (Hindi)</label>
                                                    <textarea class="form-control" id="descr_hi" name="descr_hi" placeholder="Enter Description in Hindi"></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mt-3">
                                            <div class="col-xxl-2 col-md-4 mt-4">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="toggleDiv"
                                                        id="showDiv1" value="urlRadio" checked>
                                                    <label class="form-check-label" for="showDiv1">URL</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="toggleDiv"
                                                        id="showDiv2" value="fileRadio">
                                                    <label class="form-check-label" for="showDiv2">File</label>
                                                </div>
                                            </div>

                                            <div class="col-xxl-6 col-md-4">
                                                <div id="div1">
                                                    <label for="url" class="form-label">Enter URL</label>
                                                    <input class="form-control" name="url_path" type="text"
                                                        id="url" placeholder="Enter URL"
                                                        value="{{ old('url_path') }}">
                                                    <span style="color: red" id="url_error"></span>
                                                    <span style="color: red">
                                                        @error('url_path')
                                                            {{ $message }}
                                                        @enderror
                                                    </span>
                                                </div>

                                                <!-- File Upload -->
                                                <div id="div2" style="display: none;">
                                                    <label for="uploadFile" class="form-label">
                                                        Select File
                                                        <span class="text-danger" style="font-weight:600;">(Only PDF
                                                            files, max 5&nbsp;MB)</span>
                                                    </label>
                                                    <input class="form-control" name="upload_file" type="file"
                                                        id="uploadFile" accept=".pdf" value="{{ old('upload_file') }}">
                                                    <span style="color: red" id="upload_file_error"></span>
                                                    <span style="color: red">
                                                        @error('upload_file')
                                                            {{ $message }}
                                                        @enderror
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="col-xxl-4 col-md-4">
                                                <label for="publish_date" class="form-label">Publish Date</label>
                                                <input class="form-control" name="publish_date" type="datetime-local"
                                                    id="publish_date" value="{{ now()->format('Y-m-d\TH:i') }}"
                                                    max="{{ now()->format('Y-m-d\TH:i') }}" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="align-items-center mt-4" style="text-align: center;">
                                        &nbsp;&nbsp;&nbsp;&nbsp;
                                        <button type="submit" id="submitBtn"
                                            class="btn btn-success btn-label right ms-auto nexttab nexttab"
                                            data-nexttab="v-pills-payment-tab">
                                            <i class="ri-arrow-right-line label-icon align-middle fs-16 ms-2"></i>Submit
                                        </button>
                                    </div>
                                </form>
                            </div> <!-- card-body -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('admin-assets/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('admin-assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('admin-assets/js/summernote/summernote-lite.min.js') }}"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const typeSelect = document.getElementById("type");
            const subcategoryRow = document.getElementById("subcategoryRow");
            const subcategorySelect = document.getElementById("subcategory");

            typeSelect.addEventListener("change", function() {
                let selectedValue = this.value;
                let selectedId = selectedValue.split("_")[0];
                if (["2", "5", "6"].includes(selectedId)) {
                    subcategoryRow.style.display = "block";

                    fetch(`/get-subcategories/${selectedId}`)
                        .then(res => res.json())
                        .then(data => {
                            subcategorySelect.innerHTML =
                                '<option value="" disabled selected>Select Sub Category</option>';
                            data.forEach(sub => {
                                subcategorySelect.innerHTML +=
                                    `<option value="${sub.id}">${sub.type_en} ( ${sub.type_hi} )</option>`;
                            });
                        });
                } else {
                    subcategoryRow.style.display = "none";
                    subcategorySelect.innerHTML = "";
                }
            });
        });
        // Toggle URL/File sections
        document.querySelectorAll('input[name="toggleDiv"]').forEach((radio) => {
            radio.addEventListener('change', function() {
                const urlDiv = document.getElementById('div1');
                const fileDiv = document.getElementById('div2');
                const urlInput = document.getElementById('url');
                const fileInput = document.getElementById('uploadFile');
                const urlErr = document.getElementById('url_error');
                const fileErr = document.getElementById('upload_file_error');

                if (document.getElementById('showDiv1').checked) {
                    urlDiv.style.display = 'block';
                    fileDiv.style.display = 'none';
                    if (fileInput) fileInput.value = '';
                    if (fileErr) fileErr.textContent = '';
                    $('#uploadFile').removeClass('is-invalid');
                } else {
                    urlDiv.style.display = 'none';
                    fileDiv.style.display = 'block';
                    if (urlInput) urlInput.value = '';
                    if (urlErr) urlErr.textContent = '';
                    $('#url').removeClass('is-invalid');
                }
            });
        });
    </script>

    <script>
        // Summernote init
        $('#descr_en').summernote({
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
        $('#descr_hi').summernote({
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

        // ---- File validation: PDF only, max 5 MB ----
        document.getElementById('uploadFile').addEventListener('change', function() {
            const allowedExtensions = ['pdf'];
            const fileInput = this;
            const file = fileInput.files[0];
            const errorSpan = document.getElementById('upload_file_error');

            if (!file) {
                if (errorSpan) errorSpan.textContent = '';
                $('#uploadFile').removeClass('is-invalid');
                return;
            }

            const fileName = file.name;
            const fileExtension = (fileName.split('.').pop() || '').toLowerCase();
            const maxSizeInBytes = 5 * 1024 * 1024; // 5 MB

            if (!allowedExtensions.includes(fileExtension)) {
                if (errorSpan) errorSpan.textContent = 'Only PDF files are allowed.';
                $('#uploadFile').addClass('is-invalid');
                fileInput.value = '';
            } else if (file.size > maxSizeInBytes) {
                if (errorSpan) errorSpan.textContent = 'File size must not exceed 5 MB.';
                $('#uploadFile').addClass('is-invalid');
                fileInput.value = '';
            } else {
                if (errorSpan) errorSpan.textContent = '';
                $('#uploadFile').removeClass('is-invalid');
            }
        });

        const limitFields = [{
                id: 'title_en',
                errorId: 'title_en_error',
                countId: 'title_en_count'
            },
            {
                id: 'title_hi',
                errorId: 'title_hi_error',
                countId: 'title_hi_count'
            },
        ];

        function updateCounter(el, countId, errorId) {
            const max = 500;
            let val = el.value || '';
            if (val.length > max) {
                el.value = val.substring(0, max);
                val = el.value;
            }
            if (countId) document.getElementById(countId).textContent = String(val.length);
            if (errorId && val.length <= max) document.getElementById(errorId).textContent = '';
            $(el).removeClass('is-invalid');
        }
        limitFields.forEach(f => {
            const el = document.getElementById(f.id);
            if (!el) return;
            updateCounter(el, f.countId, f.errorId);
            el.addEventListener('input', () => updateCounter(el, f.countId, f.errorId));
        });

        document.getElementById('url')?.addEventListener('input', function() {
            document.getElementById('url_error').textContent = '';
            $('#url').removeClass('is-invalid');
        });

        document.getElementById('type')?.addEventListener('change', function() {
            const err = document.getElementById('type_error');
            if (err) err.textContent = '';
            $('#type').removeClass('is-invalid');
        });

        $(document).ready(function() {
            $('#notificationForm').on('submit', function(e) {
                e.preventDefault();

                const $summary = $('#clientSummary').addClass('d-none').empty();
                const errors = [];
                let hasClientError = false;
                let firstInvalidEl = null;

                const tEn = $('#title_en').val() ? $('#title_en').val().toString() : '';
                const tHi = $('#title_hi').val() ? $('#title_hi').val().toString() : '';
                // const hEn = $('#heading_en').val() ? $('#heading_en').val().toString() : '';
                // const hHi = $('#heading_hi').val() ? $('#heading_hi').val().toString() : '';

                // $('#title_en_error,#title_hi_error,#heading_en_error,#heading_hi_error,#url_error,#upload_file_error,#type_error')
                //     .text('');
                // $('#title_en,#title_hi,#heading_en,#heading_hi,#url,#uploadFile,#type').removeClass(
                //     'is-invalid');

                $('#title_en_error,#title_hi_error,#url_error,#upload_file_error,#type_error')
                    .text('');
                $('#title_en,#title_hi,#url,#uploadFile,#type').removeClass(
                    'is-invalid');

                const typeVal = $('#type').val();
                if (!typeVal) {
                    $('#type_error').text('Please select a type.');
                    $('#type').addClass('is-invalid');
                    errors.push('Select Type is required.');
                    hasClientError = true;
                    firstInvalidEl = firstInvalidEl || document.getElementById('type');
                }

                if (!tEn.trim()) {
                    $('#title_en_error').text('This field is required.');
                    $('#title_en').addClass('is-invalid');
                    errors.push('Notification Title (English) is required.');
                    hasClientError = true;
                    firstInvalidEl = firstInvalidEl || document.getElementById('title_en');
                }
                if (!tHi.trim()) {
                    $('#title_hi_error').text('This field is required.');
                    $('#title_hi').addClass('is-invalid');
                    errors.push('Notification Title (Hindi) is required.');
                    hasClientError = true;
                    firstInvalidEl = firstInvalidEl || document.getElementById('title_hi');
                }

                function checkLen(val, id, errId, label) {
                    if (val.length > 500) {
                        $('#' + errId).text('Maximum 500 characters allowed.');
                        $('#' + id).addClass('is-invalid');
                        errors.push(label + ' must be at most 500 characters.');
                        hasClientError = true;
                        firstInvalidEl = firstInvalidEl || document.getElementById(id);
                    }
                }
                checkLen(tEn, 'title_en', 'title_en_error', 'Notification Title (English)');
                checkLen(tHi, 'title_hi', 'title_hi_error', 'Notification Title (Hindi)');

                const urlShown = $('#showDiv1').is(':checked');
                const fileShown = $('#showDiv2').is(':checked');
                const urlVal = ($('#url').val() || '').toString().trim();
                const fileObj = $('#uploadFile').get(0).files[0];

                if (urlShown) {
                    if (!urlVal) {
                        // $('#url_error').text('URL is required.');
                        // $('#url').addClass('is-invalid');
                        // errors.push('URL is required.');
                        // hasClientError = true;
                        // firstInvalidEl = firstInvalidEl || document.getElementById('url');
                    } else {
                        const urlPattern = /^(https?:\/\/)[^\s/$.?#].[^\s]*$/i;
                        if (!urlPattern.test(urlVal)) {
                            $('#url_error').text(
                                'Please enter a valid URL (must start with http:// or https://).');
                            $('#url').addClass('is-invalid');
                            errors.push('URL format is invalid.');
                            hasClientError = true;
                            firstInvalidEl = firstInvalidEl || document.getElementById('url');
                        }
                    }
                }

                if (fileShown) {
                    if (!fileObj) {
                        $('#upload_file_error').text('Please upload a PDF (max 5 MB).');
                        $('#uploadFile').addClass('is-invalid');
                        errors.push('File is required (PDF, max 5 MB).');
                        hasClientError = true;
                        firstInvalidEl = firstInvalidEl || document.getElementById('uploadFile');
                    } else {
                        const ext = (fileObj.name.split('.').pop() || '').toLowerCase();
                        const allowed = ['pdf'];
                        if (!allowed.includes(ext)) {
                            $('#upload_file_error').text('Only PDF files are allowed.');
                            $('#uploadFile').addClass('is-invalid');
                            errors.push('Only PDF files are allowed.');
                            hasClientError = true;
                            firstInvalidEl = firstInvalidEl || document.getElementById('uploadFile');
                        } else if (fileObj.size > (5 * 1024 * 1024)) {
                            $('#upload_file_error').text('File size must not exceed 5 MB.');
                            $('#uploadFile').addClass('is-invalid');
                            errors.push('File size must not exceed 5 MB.');
                            hasClientError = true;
                            firstInvalidEl = firstInvalidEl || document.getElementById('uploadFile');
                        }
                    }
                }

                if (hasClientError) {
                    if (errors.length) {
                        const list = '<ul style="margin:0; padding-left:18px;">' + errors.map(e =>
                            `<li>${e}</li>`).join('') + '</ul>';
                        $summary.html(list).removeClass('d-none');
                    }
                    if (firstInvalidEl && typeof firstInvalidEl.focus === 'function') firstInvalidEl
                        .focus();
                    firstInvalidEl?.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                    return;
                }

                const submitBtn = document.getElementById('submitBtn');
                const originalBtnHtml = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = 'Submitting...';

                var form = $(this)[0];
                var formData = new FormData(form);

                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('input[name="_token"]').val()
                    },
                    beforeSend: function() {
                        $('#loadingOverlay').show();
                    },
                    success: function(response) {
                        if (response.status === 200 || response.status === true) {
                            Swal.fire({
                                title: 'Success!',
                                text: response.message ??
                                    'Notification submitted successfully.',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                $('#notificationForm')[0].reset();
                                limitFields.forEach(f => {
                                    const el = document.getElementById(f.id);
                                    if (el) {
                                        el.value = '';
                                        updateCounter(el, f.countId, f.errorId);
                                    }
                                    $('#' + f.id).removeClass('is-invalid');
                                    $('#' + f.errorId).text('');
                                });
                                $('#url, #uploadFile, #type').removeClass('is-invalid');
                                $('#clientSummary').addClass('d-none').empty();
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: 'Warning!',
                                text: response.message ?? 'Unexpected issue occurred.',
                                icon: 'warning',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            const serverErrors = xhr.responseJSON.errors;
                            const list = '<ul style="margin:0; padding-left:18px;">' +
                                Object.values(serverErrors).map(arr => `<li>${arr[0]}</li>`)
                                .join('') +
                                '</ul>';
                            $('#clientSummary').html(list).removeClass('d-none');
                        } else {
                            Swal.fire({
                                title: 'Failed!',
                                text: 'An error occurred while submitting the form.',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    complete: function() {
                        $('#loadingOverlay').hide();
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalBtnHtml;
                    }
                });
            });
        });
    </script>
@endsection
