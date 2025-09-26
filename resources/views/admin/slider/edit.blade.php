@extends('admin.layouts.stateDashboardLayout')
@section('title', 'Edit Slider')

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Edit Slider</h4>
                        <div class="page-title-right">
                            <a href="{{ route('admin.sliderList') }}" class="btn btn-secondary">
                                <i class="ri-arrow-left-line"></i> Back to List
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Slider Information</h4>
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

                            <form action="{{ route('admin.sliderUpdate', $carouselSlider) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                
                                <div class="row">
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label for="slider_image" class="form-label">
                                                Slider Image
                                            </label>
                                            <input type="file" 
                                                   class="form-control @error('slider_image') is-invalid @enderror" 
                                                   id="slider_image" 
                                                   name="slider_image" 
                                                   accept="image/*">
                                            <div class="form-text">
                                                Supported formats: JPEG, PNG, JPG, GIF, WEBP. Max size: 2MB. Leave empty to keep current image.
                                            </div>
                                            @error('slider_image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label for="description_e" class="form-label">
                                                Description (English)
                                            </label>
                                            <textarea class="form-control @error('description_e') is-invalid @enderror" 
                                                      id="description_e" 
                                                      name="description_e" 
                                                      rows="4" 
                                                      placeholder="Enter description in English">{{ old('description_e', $carouselSlider->description_e) }}</textarea>
                                            <div class="form-text">
                                                Maximum 1000 characters
                                            </div>
                                            @error('description_e')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label for="description_h" class="form-label">
                                                Description (Hindi)
                                            </label>
                                            <textarea class="form-control @error('description_h') is-invalid @enderror" 
                                                      id="description_h" 
                                                      name="description_h" 
                                                      rows="4" 
                                                      placeholder="Enter description in Hindi">{{ old('description_h', $carouselSlider->description_h) }}</textarea>
                                            <div class="form-text">
                                                Maximum 1000 characters
                                            </div>
                                            @error('description_h')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12">
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="ri-save-line"></i> Update Slider
                                            </button>
                                            <a href="{{ route('admin.sliderList') }}" class="btn btn-secondary">
                                                <i class="ri-close-line"></i> Cancel
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Current Image</h4>
                        </div>
                        <div class="card-body">
                            <div id="current-image" class="text-center">
                                @if($carouselSlider->filepath)
                                    <img src="{{ route('slider.show', $carouselSlider->filepath) }}" 
                                         alt="Current Slider Image" 
                                         style="max-width: 100%; max-height: 300px; border-radius: 4px;">
                                @else
                                    <div class="border rounded p-4" style="min-height: 200px; display: flex; align-items: center; justify-content: center;">
                                        <div class="text-muted">
                                            <i class="ri-image-line" style="font-size: 48px;"></i>
                                            <p class="mt-2">No image available</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">New Image Preview</h4>
                        </div>
                        <div class="card-body">
                            <div id="image-preview" class="text-center">
                                <div class="border rounded p-4" style="min-height: 200px; display: flex; align-items: center; justify-content: center;">
                                    <div class="text-muted">
                                        <i class="ri-image-line" style="font-size: 48px;"></i>
                                        <p class="mt-2">New image preview will appear here</p>
                                    </div>
                                </div>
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
    // Image preview functionality
    document.getElementById('slider_image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('image-preview');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `
                    <img src="${e.target.result}" 
                         alt="Preview" 
                         style="max-width: 100%; max-height: 300px; border-radius: 4px;">
                `;
            };
            reader.readAsDataURL(file);
        } else {
            preview.innerHTML = `
                <div class="border rounded p-4" style="min-height: 200px; display: flex; align-items: center; justify-content: center;">
                    <div class="text-muted">
                        <i class="ri-image-line" style="font-size: 48px;"></i>
                        <p class="mt-2">New image preview will appear here</p>
                    </div>
                </div>
            `;
        }
    });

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
</script>
@endsection
