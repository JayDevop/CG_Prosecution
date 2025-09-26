@extends('admin.layouts.stateDashboardLayout')
@section('title', 'Video Gallery Management')

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Video Gallery Management</h4>
                        <div class="page-title-right">
                            <a href="{{ route('admin.videoGalleryCreate') }}" class="btn btn-primary">
                                <i class="ri-add-line"></i> Add New Video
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
                            <h4 class="card-title mb-0">Video Gallery List</h4>
                        </div>
                        <div class="card-body">
                            @if($videos->count() > 0)
                                <div class="row">
                                    @foreach($videos as $video)
                                        <div class="col-lg-4 col-md-6 mb-4">
                                            <div class="card h-100">
                                                <div class="position-relative">
                                                    @if($video->thumbnail_url)
                                                        <img src="{{ $video->thumbnail_url }}" 
                                                             class="card-img-top" 
                                                             alt="{{ $video->video_name }}"
                                                             style="height: 200px; object-fit: cover;">
                                                    @else
                                                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                                             style="height: 200px;">
                                                            <i class="ri-video-line" style="font-size: 48px; color: #ccc;"></i>
                                                        </div>
                                                    @endif
                                                    <div class="position-absolute top-0 end-0 m-2">
                                                        @if($video->status)
                                                            <span class="badge bg-success">Active</span>
                                                        @else
                                                            <span class="badge bg-secondary">Inactive</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="card-body d-flex flex-column">
                                                    <h5 class="card-title">{{ $video->video_name }}</h5>
                                                    <p class="card-text text-muted small">
                                                        Added: {{ $video->created_at->format('d M Y') }}
                                                    </p>
                                                    <div class="mt-auto">
                                                        <div class="btn-group w-100" role="group">
                                                            <a href="{{ route('admin.videoGalleryShow', $video) }}" 
                                                               class="btn btn-sm btn-info" 
                                                               title="View">
                                                                <i class="ri-eye-line"></i>
                                                            </a>
                                                            <a href="{{ route('admin.videoGalleryEdit', $video) }}" 
                                                               class="btn btn-sm btn-warning" 
                                                               title="Edit">
                                                                <i class="ri-edit-line"></i>
                                                            </a>
                                                            <form action="{{ route('admin.videoGalleryToggleStatus', $video) }}" 
                                                                  method="POST" 
                                                                  class="d-inline">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button type="submit" 
                                                                        class="btn btn-sm {{ $video->status ? 'btn-warning' : 'btn-success' }}" 
                                                                        title="{{ $video->status ? 'Deactivate' : 'Activate' }}">
                                                                    <i class="ri-{{ $video->status ? 'pause' : 'play' }}-line"></i>
                                                                </button>
                                                            </form>
                                                            <button type="button" 
                                                                    class="btn btn-sm btn-danger delete-video-btn" 
                                                                    title="Delete"
                                                                    data-video-id="{{ $video->id }}"
                                                                    data-video-name="{{ $video->video_name }}">
                                                                <i class="ri-delete-bin-line"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <div class="mb-3">
                                        <i class="ri-video-line" style="font-size: 64px; color: #ccc;"></i>
                                    </div>
                                    <h5 class="text-muted">No videos found</h5>
                                    <p class="text-muted">Start by adding your first video to the gallery.</p>
                                    <a href="{{ route('admin.videoGalleryCreate') }}" class="btn btn-primary">
                                        <i class="ri-add-line"></i> Add New Video
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .card {
        transition: transform 0.2s ease-in-out;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .btn-group .btn {
        margin-right: 2px;
    }
    
    .btn-group .btn:last-child {
        margin-right: 0;
    }
    
    .badge {
        font-size: 0.75rem;
    }
</style>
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
        const deleteButtons = document.querySelectorAll('.delete-video-btn');
        
        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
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
        });
    });
</script>
@endsection
