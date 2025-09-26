@extends('admin.layouts.stateDashboardLayout')
@section('title', $title ?? 'Add Event')

@section('styles')
    <link rel="stylesheet" href="{{ asset('admin-assets/css/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/css/plugins/summernote/summernote-lite.min.css') }}">
    <style>
        .redastrick {
            color: red;
        }

        .is-invalid+.invalid-feedback {
            display: block;
        }

        .preview-wrap {
            position: relative;
            display: inline-block;
            margin-right: 10px;
            margin-bottom: 10px;
        }

        .preview-img {
            max-width: 110px;
            max-height: 78px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, .1);
        }

        .preview-cover {
            max-width: 220px;
            max-height: 132px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, .1);
        }

        .btn-del-thumb {
            position: absolute;
            top: -8px;
            right: -8px;
            width: 24px;
            height: 24px;
            border-radius: 999px;
            border: 0;
            background: #dc3545;
            color: #fff;
            font-size: 14px;
            line-height: 24px;
            text-align: center;
            cursor: pointer;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .25);
        }

        #gallery_preview {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

        #loadingOverlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, .8);
            z-index: 9999;
            display: none;
            justify-content: center;
            align-items: center;
        }

        .spinner {
            border: 8px solid #f3f3f3;
            border-top: 8px solid #3498db;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            animation: spin 1s linear infinite;
        }

        .note-toolbar i {
            color: #494747;
        }
        @keyframes spin {
            0% {
                transform: rotate(0)
            }

            100% {
                transform: rotate(360deg)
            }
        }
    </style>
@endsection

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                <div id="loadingOverlay">
                    <div class="spinner"></div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">{{ $title ?? 'Add Event' }}</h4>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header align-items-center d-flex">
                                <h4 class="card-title mb-0 flex-grow-1">Event Registration</h4>
                            </div>

                            <div class="card-body">

                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form id="eventForm" action="{{ route('event.eventStore') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf

                                    <div class="row gy-3">

                                        <div class="col-md-6">
                                            <label class="form-label">Event Title (English) <span
                                                    class="redastrick">*</span></label>
                                            <input type="text" class="form-control" name="event_title_en"
                                                id="event_title_en" maxlength="200"
                                                placeholder="Enter event title in English">
                                            <div class="invalid-feedback">Please enter the English title (max 200 chars).
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Event Title (Hindi) <span
                                                    class="redastrick">*</span></label>
                                            <input type="text" class="form-control" name="event_title_hi"
                                                id="event_title_hi" maxlength="200" placeholder="हिंदी में शीर्षक लिखें">
                                            <div class="invalid-feedback">कृपया हिंदी शीर्षक दर्ज करें (अधिकतम 200 अक्षर)।
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Description (English)</label>
                                            <textarea class="form-control" id="event_description_en" name="event_description_en"
                                                placeholder="Enter description in English"></textarea>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">विवरण (Hindi)</label>
                                            <textarea class="form-control" id="event_description_hi" name="event_description_hi" placeholder="विवरण लिखें"></textarea>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Cover Photo (1280×768, ≤150KB, JPG/PNG) <span
                                                    class="redastrick">*</span></label>
                                            <input type="file" class="form-control" name="cover_photo" id="cover_photo"
                                                accept="image/jpeg,image/png">
                                            <div class="invalid-feedback">Please upload a valid cover image (JPG/PNG,
                                                1280×768, ≤150KB).</div>
                                            <div id="cover_preview" class="mt-2"></div>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">Additional Photos (up to 4, 1280×768, ≤150KB
                                                each)</label>
                                            <input type="file" class="form-control" name="photos[]" id="photos"
                                                accept="image/jpeg,image/png" multiple>
                                            <div class="invalid-feedback"></div>
                                            <div id="gallery_preview" class="mt-2"></div>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label">PDF (≤2MB)</label>
                                            <input type="file" class="form-control" name="pdf_document" id="pdf_document"
                                                accept="application/pdf">
                                            <div class="invalid-feedback">Please upload a valid PDF up to 2MB.</div>
                                            <div id="pdf_preview" class="mt-2"></div>
                                        </div>

                                    </div>

                                    <div class="text-center mt-4">
                                        <button type="reset" class="btn btn-light">Reset</button>
                                        <button type="submit" class="btn btn-success ms-2">Submit</button>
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
    <script src="{{ asset('admin-assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('admin-assets/js/summernote/summernote-lite.min.js') }}"></script>

    <script>
        // --- WYSIWYG (optional) ---
        $('#event_description_en').summernote({
            placeholder: 'Enter description in English',
            tabsize: 2,
            height: 160,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['height', ['height']]
            ]
        });
        $('#event_description_hi').summernote({
            placeholder: 'हिंदी में विवरण लिखें',
            tabsize: 2,
            height: 160,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['height', ['height']]
            ]
        });

        // ---------- Image utilities (exact dims + size checks) ----------
        async function readImageDimensions(file) {
            if ('createImageBitmap' in window) {
                try {
                    const bmp = await createImageBitmap(file);
                    const out = {
                        width: bmp.width,
                        height: bmp.height
                    };
                    if (bmp.close) bmp.close();
                    return out;
                } catch (e) {}
            }
            return new Promise((resolve, reject) => {
                const url = URL.createObjectURL(file);
                const img = new Image();
                img.onload = () => {
                    resolve({
                        width: img.naturalWidth,
                        height: img.naturalHeight
                    });
                    URL.revokeObjectURL(url);
                };
                img.onerror = (err) => {
                    URL.revokeObjectURL(url);
                    reject(err || new Error('img load error'));
                };
                img.src = url;
            });
        }

        async function validateImage({
            file,
            maxBytes,
            allowedDims
        }) {
            if (!file) return {
                ok: true
            };
            const typeOk = /image\/(jpeg|jpg|png)$/i.test(file.type || '');
            if (!typeOk) return {
                ok: false,
                msg: 'Only JPG/PNG images are allowed.'
            };

            if (typeof maxBytes === 'number' && file.size > maxBytes) {
                return {
                    ok: false,
                    msg: 'Image must be ≤ ' + Math.floor(maxBytes / 1024) + 'KB.'
                };
            }

            if (Array.isArray(allowedDims) && allowedDims.length) {
                const d = await readImageDimensions(file);
                const match = allowedDims.some(({
                    w,
                    h
                }) => (d.width === w && d.height === h));
                if (!match) return {
                    ok: false,
                    msg: 'Image must be exactly 1280×768 pixels.'
                };
            }
            return {
                ok: true
            };
        }

        function renderThumb({
            container,
            src,
            large = false,
            onDelete
        }) {
            const wrap = document.createElement('div');
            wrap.className = 'preview-wrap';
            const img = document.createElement('img');
            img.className = large ? 'preview-cover' : 'preview-img';
            img.src = src;
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn-del-thumb';
            btn.textContent = '×';
            btn.addEventListener('click', onDelete);
            wrap.appendChild(img);
            wrap.appendChild(btn);
            container.appendChild(wrap);
        }

        function buildFileList(filesArray) {
            try {
                const dt = new DataTransfer();
                filesArray.forEach(f => dt.items.add(f));
                return dt.files;
            } catch {
                return null;
            }
        }
        const CAN_SYNC = (() => {
            try {
                return !!new DataTransfer();
            } catch {
                return false;
            }
        })();

        const ORIENTS = [{
            w: 1280,
            h: 768
        }];
        const MAX150 = 150 * 1024; // bytes
        const MAX_PDF = 2 * 1024 * 1024;

        let galleryFiles = [];

        function syncGalleryInput() {
            if (!CAN_SYNC) return;
            const list = buildFileList(galleryFiles);
            if (list) document.getElementById('photos').files = list;
        }

        function renderGallery() {
            const holder = document.getElementById('gallery_preview');
            holder.innerHTML = '';
            galleryFiles.forEach((file, idx) => {
                const fr = new FileReader();
                fr.onload = (e) => {
                    renderThumb({
                        container: holder,
                        src: e.target.result,
                        onDelete: () => {
                            galleryFiles.splice(idx, 1);
                            syncGalleryInput();
                            renderGallery();
                        }
                    });
                };
                fr.readAsDataURL(file);
            });
        }

        // Cover validation + preview
        document.getElementById('cover_photo').addEventListener('change', async function() {
            const file = this.files[0] || null;
            const fb = this.nextElementSibling; // invalid-feedback
            const prev = document.getElementById('cover_preview');
            prev.innerHTML = '';
            this.classList.remove('is-invalid');
            fb.style.display = 'none';

            if (!file) return;

            const res = await validateImage({
                file,
                maxBytes: MAX150,
                allowedDims: ORIENTS
            });
            if (!res.ok) {
                this.classList.add('is-invalid');
                fb.textContent = res.msg;
                fb.style.display = 'block';
                this.value = '';
                return;
            }

            const rd = new FileReader();
            rd.onload = (e) => {
                renderThumb({
                    container: prev,
                    src: e.target.result,
                    large: true,
                    onDelete: () => {
                        document.getElementById('cover_photo').value = '';
                        prev.innerHTML = '';
                    }
                });
            };
            rd.readAsDataURL(file);
        });

        // Gallery validation + preview
        document.getElementById('photos').addEventListener('change', async function() {
            const fb = this.nextElementSibling; // invalid-feedback (div)
            fb.style.display = 'none';
            fb.textContent = '';
            this.classList.remove('is-invalid');

            const incoming = Array.from(this.files || []);
            if (incoming.length === 0) return;

            // limit 4 total
            const spaceLeft = 4 - galleryFiles.length;
            if (spaceLeft <= 0) {
                this.classList.add('is-invalid');
                fb.style.display = 'block';
                fb.textContent = 'You can upload at most 4 images.';
                this.value = '';
                return;
            }

            // Validate each incoming
            for (const f of incoming.slice(0, spaceLeft)) {
                const r = await validateImage({
                    file: f,
                    maxBytes: MAX150,
                    allowedDims: ORIENTS
                });
                if (!r.ok) {
                    this.classList.add('is-invalid');
                    fb.style.display = 'block';
                    fb.textContent = r.msg;
                    this.value = '';
                    return;
                }
            }

            galleryFiles = galleryFiles.concat(incoming.slice(0, spaceLeft));
            if (galleryFiles.length > 4) galleryFiles = galleryFiles.slice(0, 4);

            // sync input (for browsers that allow it)
            syncGalleryInput();
            renderGallery();
            this.value = '';
        });

        // PDF preview + checks
        document.getElementById('pdf_document').addEventListener('change', function() {
            const f = this.files[0] || null;
            const fb = this.nextElementSibling; // invalid-feedback
            const prev = document.getElementById('pdf_preview');
            prev.innerHTML = '';
            this.classList.remove('is-invalid');
            fb.style.display = 'none';

            if (!f) return;

            const isPdf = /pdf$/i.test(f.type);
            const under2 = f.size <= MAX_PDF;
            if (!isPdf || !under2) {
                this.classList.add('is-invalid');
                fb.style.display = 'block';
                fb.textContent = 'Only PDF up to 2MB is allowed.';
                this.value = '';
                return;
            }

            const badge = document.createElement('span');
            badge.className = 'badge bg-light text-dark border';
            badge.textContent = f.name + ' (' + Math.ceil(f.size / 1024) + ' KB)';
            const rm = document.createElement('button');
            rm.type = 'button';
            rm.className = 'btn btn-sm btn-danger ms-2';
            rm.textContent = 'Remove';
            rm.addEventListener('click', () => {
                document.getElementById('pdf_document').value = '';
                prev.innerHTML = '';
            });
            prev.appendChild(badge);
            prev.appendChild(rm);
        });

        // Basic text required flags
        ['event_title_en', 'event_title_hi'].forEach(id => {
            document.getElementById(id).addEventListener('input', function() {
                this.classList.remove('is-invalid');
                if (this.nextElementSibling && this.nextElementSibling.classList.contains(
                        'invalid-feedback')) {
                    this.nextElementSibling.style.display = 'none';
                }
            });
        });

        // Submit
        document.getElementById('eventForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            // Client-side validations
            let ok = true;

            const titleEn = (document.getElementById('event_title_en').value || '').trim();
            const titleHi = (document.getElementById('event_title_hi').value || '').trim();

            if (!titleEn.length) {
                ok = false;
                const el = document.getElementById('event_title_en');
                el.classList.add('is-invalid');
                el.nextElementSibling.style.display = 'block';
            }
            if (!titleHi.length) {
                ok = false;
                const el = document.getElementById('event_title_hi');
                el.classList.add('is-invalid');
                el.nextElementSibling.style.display = 'block';
            }

            const coverEl = document.getElementById('cover_photo');
            const cover = coverEl.files[0] || null;
            if (!cover) {
                ok = false;
                coverEl.classList.add('is-invalid');
                coverEl.nextElementSibling.style.display = 'block';
                coverEl.nextElementSibling.textContent = 'Cover image is required.';
            }
            if (!ok) return;

            // Prepare FormData
            const rawFD = new FormData(this);
            const fd = new FormData();
            for (const [k, v] of rawFD.entries()) {
                if (k === 'photos[]') continue; // we rebuild after curation
                fd.append(k, v);
            }
            // curated gallery files
            galleryFiles.forEach(f => fd.append('photos[]', f, f.name));

            // AJAX submit
            const btns = this.querySelectorAll('button[type="submit"],button[type="reset"]');
            btns.forEach(b => b.disabled = true);
            document.getElementById('loadingOverlay').style.display = 'flex';

            fetch(this.getAttribute('action'), {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': this.querySelector('input[name="_token"]').value
                    },
                    body: fd
                })
                .then(async (r) => ({
                    ok: r.ok,
                    status: r.status,
                    json: await r.json().catch(() => ({}))
                }))
                .then(({
                    ok,
                    status,
                    json
                }) => {
                    if (ok && (json.status === true || status === 200)) {
                        Swal.fire({
                                title: 'Success',
                                text: json.message || 'Event saved successfully.',
                                icon: 'success'
                            })
                            .then(() => {
                                // Reset form + previews
                                document.getElementById('eventForm').reset();
                                document.getElementById('cover_preview').innerHTML = '';
                                document.getElementById('gallery_preview').innerHTML = '';
                                document.getElementById('pdf_preview').innerHTML = '';
                                galleryFiles = [];
                                // Clear summernote content
                                $('#event_description_en').summernote('reset');
                                $('#event_description_hi').summernote('reset');
                            });
                    } else if (status === 422 && json && json.errors) {
                        // Map server errors to fields
                        Object.keys(json.errors).forEach((field) => {
                            let el = document.querySelector('[name="' + field + '"]');
                            if (!el && field.startsWith('photos')) el = document.getElementById(
                                'photos');
                            if (!el && field === 'cover_photo') el = document.getElementById(
                                'cover_photo');
                            if (!el && field === 'pdf_document') el = document.getElementById(
                                'pdf_document');
                            if (el) {
                                el.classList.add('is-invalid');
                                // show feedback near input
                                let fb = el.nextElementSibling;
                                if (!fb || !fb.classList.contains('invalid-feedback')) {
                                    const wrap = el.closest('.col-md-4, .col-md-6, .col-md-12');
                                    if (wrap) fb = wrap.querySelector('.invalid-feedback');
                                }
                                if (fb) {
                                    fb.textContent = (json.errors[field] || [])[0] ||
                                        'Invalid value';
                                    fb.style.display = 'block';
                                }
                            }
                        });
                        Swal.fire({
                            title: 'Validation Error',
                            text: 'Please fix the highlighted fields.',
                            icon: 'error'
                        });
                    } else {
                        Swal.fire({
                            title: 'Failed',
                            text: (json && json.message) || 'An error occurred.',
                            icon: 'error'
                        });
                    }
                })
                .catch(() => Swal.fire({
                    title: 'Failed',
                    text: 'Network error occurred.',
                    icon: 'error'
                }))
                .finally(() => {
                    btns.forEach(b => b.disabled = false);
                    document.getElementById('loadingOverlay').style.display = 'none';
                });
        });
    </script>
@endsection
