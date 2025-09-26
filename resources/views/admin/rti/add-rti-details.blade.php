@extends('admin.layouts.stateDashboardLayout')
@section('title', '')

@section('styles')

@endsection

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">Add RTI/Officer Details</h4>
                            <div class="page-title-right">
                                <a href="{{ route('rti.list') }}" class="btn btn-secondary">
                                    <i class="ri-arrow-right-line"></i> RTI and Officers List
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <!-- Left: Upload Form -->
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title mb-0">RTI Officer Details</h4>
                            </div>
                            <div class="card-body">
                                {{-- Success Message --}}
                                @if (session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                {{-- Error Message --}}
                                @if (session('error'))
                                    <div class="alert alert-danger">
                                        {{ session('error') }}
                                    </div>
                                @endif

                                {{-- Validation Errors --}}
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form action="{{ route('admin.rtiOfficerDetails') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf

                                    <div class="row">
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label for="rti_type" class="form-label">
                                                    RTI/Officer Details Type <span class="text-danger">*</span>
                                                </label>
                                                <select class="form-control" id="rti_type" name="rti_type">
                                                    <option value="RD">RTI Details</option>
                                                    <option value="RO">RTI Officers Details</option>
                                                </select>
                                                @error('rti_type')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label for="title" class="form-label">
                                                    Title (In English) <span class="text-danger">*</span>
                                                </label>
                                                <input type="text"
                                                    class="form-control @error('title') is-invalid @enderror" id="title"
                                                    name="title" value="{{ old('title') }}" required>
                                                @error('title')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                         <div class="col-12">
                                            <div class="mb-3">
                                                <label for="title_hi" class="form-label">
                                                    Title (in Hindi) <span class="text-danger">*</span>
                                                </label>
                                                <input type="text"
                                                    class="form-control @error('title_hi') is-invalid @enderror" id="title_hi"
                                                    name="title_hi" value="{{ old('title_hi') }}" required>
                                                @error('title')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label for="pdf_file" class="form-label">
                                                    Upload PDF <span class="text-danger">*</span>
                                                </label>
                                                <input type="file"
                                                    class="form-control @error('pdf_file') is-invalid @enderror"
                                                    id="pdf_file" name="pdf_file" accept="application/pdf" required>
                                                <div class="form-text">
                                                    Supported format: PDF only. Max size: 5 MB
                                                </div>
                                                @error('pdf_file')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12 d-flex gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="ri-save-line"></i> Save PDF
                                            </button>
                                            <a href="{{ route('admin.imageGallery') }}" class="btn btn-secondary">
                                                <i class="ri-close-line"></i> Cancel
                                            </a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Preview / Gallery -->
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title mb-0">Preview</h4>
                            </div>
                            <div class="card-body">
                                <div id="pdf-preview" class="text-center">
                                    <div class="border rounded p-4"
                                        style="min-height: 200px; display: flex; align-items: center; justify-content: center;">
                                        <span class="text-muted">PDF preview will appear here after upload</span>
                                    </div>
                                </div>

                                <hr>

                                {{-- Show already uploaded PDFs --}}
                                <div class="row mt-4">
                                    @foreach ($files as $pdf)
                                        <div class="col-12 mb-3">
                                            <h6>{{ $pdf->title }}</h6>
                                            <iframe src="{{ route('gallery.show', $pdf->file_url) }}"
                                                width="100%" height="400px" class="border rounded"></iframe>
                                        </div>
                                    @endforeach
                                </div </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    </div>

@endsection

@section('scripts')
    <script>
        // Live PDF preview
        document.getElementById('pdf_file').addEventListener('change', function(event) {
            let preview = document.getElementById('pdf-preview');
            preview.innerHTML = ""; // clear old preview
            if (event.target.files.length > 0) {
                let src = URL.createObjectURL(event.target.files[0]);
                let iframe = document.createElement("iframe");
                iframe.src = src;
                iframe.width = "100%";
                iframe.height = "400px";
                iframe.classList.add("border", "rounded");
                preview.appendChild(iframe);
            }
        });
    </script>
@endsection
