@extends('admin.layouts.stateDashboardLayout')
@section('title', 'Edit Biodata')

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Edit Biodata</h4>
                        <div class="page-title-right">
                            <a href="{{ route('admin.biodataList') }}" class="btn btn-secondary">
                                <i class="ri-arrow-left-line"></i> Back to List
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Biodata Information</h4>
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

                            <form action="{{ route('admin.biodataUpdate', $biodataOfficerCurator) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="fullname_english" class="form-label">
                                                Full Name (English) <span class="text-danger">*</span>
                                            </label>
                                            <input type="text"
                                                   class="form-control @error('fullname_english') is-invalid @enderror"
                                                   id="fullname_english"
                                                   name="fullname_english"
                                                   value="{{ old('fullname_english', $biodataOfficerCurator->fullname_english) }}"
                                                   placeholder="Enter full name in English"
                                                   required>
                                            <div class="form-text">
                                                Maximum 500 characters
                                            </div>
                                            @error('fullname_english')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="fullname_hindi" class="form-label">
                                                Full Name (Hindi)
                                            </label>
                                            <input type="text"
                                                   class="form-control @error('fullname_hindi') is-invalid @enderror"
                                                   id="fullname_hindi"
                                                   name="fullname_hindi"
                                                   value="{{ old('fullname_hindi', $biodataOfficerCurator->fullname_hindi) }}"
                                                   placeholder="Enter full name in Hindi">
                                            <div class="form-text">
                                                Maximum 500 characters
                                            </div>
                                            @error('fullname_hindi')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="designation" class="form-label">
                                                Designation
                                            </label>
                                            <input type="text"
                                                   class="form-control @error('designation') is-invalid @enderror"
                                                   id="designation"
                                                   name="designation"
                                                   value="{{ old('designation', $biodataOfficerCurator->designation) }}"
                                                   placeholder="Enter designation">
                                            <div class="form-text">
                                                Maximum 100 characters
                                            </div>
                                            @error('designation')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                     <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="designation_hindi" class="form-label">
                                                Designation (Hindi)
                                            </label>
                                            <input type="text"
                                                   class="form-control @error('designation_hindi') is-invalid @enderror"
                                                   id="designation_hindi"
                                                   name="designation_hindi"
                                                   value="{{ old('designation_hindi', $biodataOfficerCurator->designation_hindi) }}"
                                                   placeholder="Enter designation (Hindi)">
                                            <div class="form-text">
                                                Maximum 100 characters
                                            </div>
                                            @error('designation_hindi')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="office" class="form-label">
                                                Office
                                            </label>
                                            <input type="text"
                                                   class="form-control @error('office') is-invalid @enderror"
                                                   id="office"
                                                   name="office"
                                                   value="{{ old('office', $biodataOfficerCurator->office) }}"
                                                   placeholder="Enter office name">
                                            <div class="form-text">
                                                Maximum 255 characters
                                            </div>
                                            @error('office')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="email" class="form-label">
                                                Email
                                            </label>
                                            <input type="email"
                                                   class="form-control @error('email') is-invalid @enderror"
                                                   id="email"
                                                   name="email"
                                                   value="{{ old('email', $biodataOfficerCurator->email) }}"
                                                   placeholder="Enter email address">
                                            <div class="form-text">
                                                Maximum 40 characters
                                            </div>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="image" class="form-label">
                                                Profile Image
                                            </label>
                                            <input type="file"
                                                   class="form-control @error('image') is-invalid @enderror"
                                                   id="image"
                                                   name="image"
                                                   accept="image/*">
                                            <div class="form-text">
                                                Supported formats: JPEG, PNG, JPG (Max: 2MB)
                                            </div>
                                            @error('image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label for="file" class="form-label">
                                                Biodata File
                                            </label>
                                            <input type="file"
                                                   class="form-control @error('file') is-invalid @enderror"
                                                   id="file"
                                                   name="file"
                                                   accept=".pdf">
                                            <div class="form-text">
                                                Supported formats: PDF (Max: 10MB)
                                            </div>
                                            @error('file')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Current Files Display -->
                                @if($biodataOfficerCurator->image_path || $biodataOfficerCurator->file_path)
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5 class="card-title mb-0">Current Files</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        @if($biodataOfficerCurator->image_path)
                                                            <div class="col-md-6">
                                                                <div class="text-center">
                                                                    <img src="{{ route('biodata.image', $biodataOfficerCurator->image_path) }}"
                                                                         alt="Current Image"
                                                                         class="img-fluid rounded"
                                                                         style="max-height: 200px;">
                                                                    <p class="mt-2 small text-muted">Current Profile Image</p>
                                                                </div>
                                                            </div>
                                                        @endif

                                                        @if($biodataOfficerCurator->file_path)
                                                            <div class="col-md-6">
                                                                <div class="text-center">
                                                                    <div class="border rounded p-4">
                                                                        <i class="ri-file-line" style="font-size: 48px; color: #6c757d;"></i>
                                                                        <p class="mt-2 mb-0">{{ $biodataOfficerCurator->file_name }}</p>
                                                                        <a href="{{ route('biodata.file', $biodataOfficerCurator->file_path) }}"
                                                                           target="_blank"
                                                                           class="btn btn-sm btn-outline-primary mt-2">
                                                                            <i class="ri-download-line"></i> Download
                                                                        </a>
                                                                    </div>
                                                                    <p class="mt-2 small text-muted">Current Biodata File</p>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="row">
                                    <div class="col-12">
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="ri-save-line"></i> Update Biodata
                                            </button>
                                            <a href="{{ route('admin.biodataList') }}" class="btn btn-secondary">
                                                <i class="ri-close-line"></i> Cancel
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>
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
    @if (session('status') === 'success')
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session("statusMsg") }}',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK'
        });
    @elseif (session('status') === 'danger')
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '{{ session("statusMsg") }}',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK'
        });
    @endif

    // Image preview functionality
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // Create or update preview
                let preview = document.getElementById('image-preview');
                if (!preview) {
                    preview = document.createElement('div');
                    preview.id = 'image-preview';
                    preview.className = 'mt-3';
                    document.getElementById('image').parentNode.appendChild(preview);
                }
                preview.innerHTML = `
                    <div class="alert alert-info">
                        <i class="ri-image-line"></i> New image selected: ${file.name}
                    </div>
                    <div class="border rounded p-3 text-center">
                        <img src="${e.target.result}" alt="Preview" class="img-fluid" style="max-height: 200px;">
                        <p class="mt-2 small text-muted">New Image Preview</p>
                    </div>
                `;
            };
            reader.readAsDataURL(file);
        }
    });

    // File name display
    document.getElementById('file').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            let fileInfo = document.getElementById('file-info');
            if (!fileInfo) {
                fileInfo = document.createElement('div');
                fileInfo.id = 'file-info';
                fileInfo.className = 'mt-2';
                document.getElementById('file').parentNode.appendChild(fileInfo);
            }
            fileInfo.innerHTML = `
                <div class="alert alert-info">
                    <i class="ri-file-line"></i> New file selected: ${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)
                </div>
            `;
        }
    });
</script>
@endsection
