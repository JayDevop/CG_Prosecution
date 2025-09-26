@extends('admin.layouts.stateDashboardLayout')
@section('title', 'View Video')

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">View Video</h4>
                        <div class="page-title-right">
                            <a href="{{ route('admin.videoGalleryList') }}" class="btn btn-secondary">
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
                            <h4 class="card-title mb-0">Video Details</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Video Name</label>
                                        <div class="p-3 bg-light rounded">
                                            {{ $youtubeVideoGallery->video_name }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">YouTube Link</label>
                                        <div class="p-3 bg-light rounded">
                                            <a href="{{ $youtubeVideoGallery->video_link }}" 
                                               target="_blank" 
                                               class="text-decoration-none">
                                                {{ $youtubeVideoGallery->video_link }}
                                                <i class="ri-external-link-line ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Status</label>
                                        <div class="p-3 bg-light rounded">
                                            @if($youtubeVideoGallery->status)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-secondary">Inactive</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Video ID</label>
                                        <div class="p-3 bg-light rounded">
                                            {{ $youtubeVideoGallery->video_id ?? 'N/A' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Created Date</label>
                                        <div class="p-3 bg-light rounded">
                                            {{ $youtubeVideoGallery->created_at ? $youtubeVideoGallery->created_at->format('d M Y H:i') : 'N/A' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Last Updated</label>
                                        <div class="p-3 bg-light rounded">
                                            {{ $youtubeVideoGallery->updated_at ? $youtubeVideoGallery->updated_at->format('d M Y H:i') : 'N/A' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Video Preview</h4>
                        </div>
                        <div class="card-body">
                            @if($youtubeVideoGallery->thumbnail_url)
                                <div class="position-relative">
                                    <img src="{{ $youtubeVideoGallery->thumbnail_url }}" 
                                         alt="{{ $youtubeVideoGallery->video_name }}" 
                                         class="img-fluid rounded"
                                         style="width: 100%; height: 200px; object-fit: cover;">
                                    <div class="position-absolute top-50 start-50 translate-middle">
                                        <i class="ri-play-circle-fill text-white" style="font-size: 48px; text-shadow: 2px 2px 4px rgba(0,0,0,0.5);"></i>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <a href="{{ $youtubeVideoGallery->video_link }}" 
                                       target="_blank" 
                                       class="btn btn-primary w-100">
                                        <i class="ri-play-line"></i> Watch on YouTube
                                    </a>
                                </div>
                            @else
                                <div class="text-center">
                                    <div class="border rounded p-4" style="min-height: 200px; display: flex; align-items: center; justify-content: center;">
                                        <div class="text-muted">
                                            <i class="ri-video-line" style="font-size: 48px;"></i>
                                            <p class="mt-2">No thumbnail available</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Actions</h4>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('admin.videoGalleryEdit', $youtubeVideoGallery) }}" 
                                   class="btn btn-warning">
                                    <i class="ri-edit-line"></i> Edit Video
                                </a>
                                <form action="{{ route('admin.videoGalleryToggleStatus', $youtubeVideoGallery) }}" 
                                      method="POST" 
                                      class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            class="btn {{ $youtubeVideoGallery->status ? 'btn-warning' : 'btn-success' }} w-100">
                                        <i class="ri-{{ $youtubeVideoGallery->status ? 'pause' : 'play' }}-line"></i> 
                                        {{ $youtubeVideoGallery->status ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                                <button type="button" 
                                        class="btn btn-danger delete-video-btn" 
                                        data-video-id="{{ $youtubeVideoGallery->id }}"
                                        data-video-name="{{ $youtubeVideoGallery->video_name }}">
                                    <i class="ri-delete-bin-line"></i> Delete Video
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="card mt-3">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Quick Info</h4>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">ID:</span>
                                        <span class="fw-semibold">#{{ $youtubeVideoGallery->id }}</span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Created By:</span>
                                        <span class="fw-semibold">{{ $youtubeVideoGallery->created_by ?? 'N/A' }}</span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Updated By:</span>
                                        <span class="fw-semibold">{{ $youtubeVideoGallery->updated_by ?? 'N/A' }}</span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Created IP:</span>
                                        <span class="fw-semibold">{{ $youtubeVideoGallery->created_ip ?? 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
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

    // Delete confirmation with SweetAlert2
    document.addEventListener('DOMContentLoaded', function() {
        const deleteButton = document.querySelector('.delete-video-btn');
        
        if (deleteButton) {
            deleteButton.addEventListener('click', function() {
                const videoId = this.getAttribute('data-video-id');
                const videoName = this.getAttribute('data-video-name');
                
                Swal.fire({
                    title: 'Are you sure?',
                    text: `You are about to delete video: "${videoName}"`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show loading state
                        Swal.fire({
                            title: 'Deleting...',
                            text: 'Please wait while we delete the video.',
                            icon: 'info',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            showConfirmButton: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                        
                        // Create and submit the delete form
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = `{{ url('admin/video-gallery') }}/${videoId}`;
                        
                        // Add CSRF token
                        const csrfToken = document.createElement('input');
                        csrfToken.type = 'hidden';
                        csrfToken.name = '_token';
                        csrfToken.value = '{{ csrf_token() }}';
                        form.appendChild(csrfToken);
                        
                        // Add method override for DELETE
                        const methodField = document.createElement('input');
                        methodField.type = 'hidden';
                        methodField.name = '_method';
                        methodField.value = 'DELETE';
                        form.appendChild(methodField);
                        
                        // Append to body and submit
                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            });
        }
    });
</script>
@endsection
