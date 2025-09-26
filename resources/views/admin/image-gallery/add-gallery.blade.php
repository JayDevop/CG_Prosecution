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
                            <h4 class="mb-sm-0">Add New Image</h4>
                            <div class="page-title-right">
                                <a href="{{ route('gallery.list') }}" class="btn btn-secondary">
                                    <i class="ri-arrow-right-line"></i> Image Gallery List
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
                                <h4 class="card-title mb-0">Image Information</h4>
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

                                <form action="{{ route('admin.imageGallery') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf

                                    <div class="row">
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label for="image_title" class="form-label">
                                                    Image Title (In English) <span class="text-danger">*</span>
                                                </label>
                                                <input type="text"
                                                    class="form-control @error('image_title') is-invalid @enderror"
                                                    id="image_title" name="image_title" value="{{ old('image_title') }}"
                                                    required>
                                                @error('image_title')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                           <div class="col-12">
                                            <div class="mb-3">
                                                <label for="image_title_hi" class="form-label">
                                                    Image Title (In Hindi) <span class="text-danger">*</span>
                                                </label>
                                                <input type="text"
                                                    class="form-control @error('image_title_hi') is-invalid @enderror"
                                                    id="image_title_hi" name="image_title_hi" value="{{ old('image_title_hi') }}"
                                                    required>
                                                @error('image_title_hi')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label for="image_file" class="form-label">
                                                    Upload Image <span class="text-danger">*</span>
                                                </label>
                                                <input type="file"
                                                    class="form-control @error('image_file') is-invalid @enderror"
                                                    id="image_file" name="image_file" accept="image/*" required>
                                                <div class="form-text">
                                                    Supported formats: JPEG, PNG, JPG, GIF. Max size: 2MB
                                                </div>
                                                @error('image_file')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12">
                                            <div class="d-flex gap-2">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="ri-save-line"></i> Save Image
                                                </button>
                                                <a href="{{ route('admin.imageGallery') }}" class="btn btn-secondary">
                                                    <i class="ri-close-line"></i> Cancel
                                                </a>
                                            </div>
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
                                <div id="image-preview" class="text-center">
                                    <div class="border rounded p-4"
                                        style="min-height: 200px; display: flex; align-items: center; justify-content: center;">
                                        <div class="text-muted">
                                            <i class="ri-image-line" style="font-size: 48px;"></i>
                                            <p class="mt-2">Image preview will appear here</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- @if (isset($images) && $images->count() > 0)
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Gallery</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row g-2">
                                        @foreach ($images as $img)
                                            <div class="col-6">
                                                <div class="border rounded p-1">
                                                    <img src="{{ route('gallery.show', $img->file_url) }}"
                                                        alt="{{ $img->image_title }}" class="img-fluid rounded"
                                                        style="height: 120px; object-fit: cover; width: 100%;">
                                                    <p class="small text-truncate mt-1 mb-0">{{ $img->image_title }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')

    <script>
        // Live preview
        document.getElementById('image_file').addEventListener('change', function(event) {
            let preview = document.getElementById('image-preview');
            preview.innerHTML = "";
            if (event.target.files.length > 0) {
                let src = URL.createObjectURL(event.target.files[0]);
                let img = document.createElement("img");
                img.src = src;
                img.classList.add("img-fluid", "rounded");
                img.style.maxHeight = "250px";
                preview.appendChild(img);
            }
        });
    </script>
@endsection
