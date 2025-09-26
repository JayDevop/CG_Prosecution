@extends('admin.layouts.stateDashboardLayout')
@section('title', 'Edit Video')

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Edit Video</h4>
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
                            <h4 class="card-title mb-0">Video Information</h4>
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

                            <form action="{{ route('admin.videoGalleryUpdate', $youtubeVideoGallery) }}" method="POST">
                                @csrf
                                @method('PUT')
                                
                                <div class="row">
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label for="video_name" class="form-label">
                                                Video Name <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" 
                                                   class="form-control @error('video_name') is-invalid @enderror" 
                                                   id="video_name" 
                                                   name="video_name" 
                                                   value="{{ old('video_name', $youtubeVideoGallery->video_name) }}"
                                                   placeholder="Enter video name"
                                                   required>
                                            <div class="form-text">
                                                Maximum 255 characters
                                            </div>
                                            @error('video_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label for="video_link" class="form-label">
                                                YouTube Video Link <span class="text-danger">*</span>
                                            </label>
                                            <input type="url" 
                                                   class="form-control @error('video_link') is-invalid @enderror" 
                                                   id="video_link" 
                                                   name="video_link" 
                                                   value="{{ old('video_link', $youtubeVideoGallery->video_link) }}"
                                                   placeholder="https://www.youtube.com/watch?v=VIDEO_ID"
                                                   required>
                                            <div class="form-text">
                                                Enter the full YouTube URL (e.g., https://www.youtube.com/watch?v=VIDEO_ID)
                                            </div>
                                            @error('video_link')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" 
                                                       type="checkbox" 
                                                       id="status" 
                                                       name="status" 
                                                       value="1"
                                                       {{ old('status', $youtubeVideoGallery->status) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="status">
                                                    Active (Video will be visible in gallery)
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12">
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="ri-save-line"></i> Update Video
                                            </button>
                                            <a href="{{ route('admin.videoGalleryList') }}" class="btn btn-secondary">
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
                            <h4 class="card-title mb-0">Current Video</h4>
                        </div>
                        <div class="card-body">
                            <div class="text-center">
                                @if($youtubeVideoGallery->thumbnail_url)
                                    <img src="{{ $youtubeVideoGallery->thumbnail_url }}" 
                                         alt="{{ $youtubeVideoGallery->video_name }}" 
                                         class="img-fluid rounded"
                                         style="max-height: 200px; width: 100%; object-fit: cover;">
                                    <p class="mt-2 small text-muted">Video ID: {{ $youtubeVideoGallery->video_id }}</p>
                                @else
                                    <div class="border rounded p-4" style="min-height: 200px; display: flex; align-items: center; justify-content: center;">
                                        <div class="text-muted">
                                            <i class="ri-video-line" style="font-size: 48px;"></i>
                                            <p class="mt-2">No thumbnail available</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Preview</h4>
                        </div>
                        <div class="card-body">
                            <div id="video-preview" class="text-center">
                                <div class="border rounded p-4" style="min-height: 200px; display: flex; align-items: center; justify-content: center;">
                                    <div class="text-muted">
                                        <i class="ri-video-line" style="font-size: 48px;"></i>
                                        <p class="mt-2">Video preview will appear here</p>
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
    // Video preview functionality
    document.getElementById('video_link').addEventListener('input', function(e) {
        const videoLink = e.target.value;
        const preview = document.getElementById('video-preview');
        
        if (videoLink) {
            // Extract video ID from various YouTube URL formats
            const patterns = [
                /(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]{11})/,
                /youtube\.com\/v\/([a-zA-Z0-9_-]{11})/,
            ];

            let videoId = null;
            for (const pattern of patterns) {
                const match = videoLink.match(pattern);
                if (match) {
                    videoId = match[1];
                    break;
                }
            }

            if (videoId) {
                preview.innerHTML = `
                    <div class="position-relative">
                        <img src="https://img.youtube.com/vi/${videoId}/maxresdefault.jpg" 
                             alt="Video Thumbnail" 
                             class="img-fluid rounded"
                             style="max-height: 200px; width: 100%; object-fit: cover;">
                        <div class="position-absolute top-50 start-50 translate-middle">
                            <i class="ri-play-circle-fill text-white" style="font-size: 48px; text-shadow: 2px 2px 4px rgba(0,0,0,0.5);"></i>
                        </div>
                    </div>
                    <p class="mt-2 small text-muted">Video ID: ${videoId}</p>
                `;
            } else {
                preview.innerHTML = `
                    <div class="border rounded p-4" style="min-height: 200px; display: flex; align-items: center; justify-content: center;">
                        <div class="text-muted">
                            <i class="ri-error-warning-line" style="font-size: 48px;"></i>
                            <p class="mt-2">Invalid YouTube URL</p>
                        </div>
                    </div>
                `;
            }
        } else {
            preview.innerHTML = `
                <div class="border rounded p-4" style="min-height: 200px; display: flex; align-items: center; justify-content: center;">
                    <div class="text-muted">
                        <i class="ri-video-line" style="font-size: 48px;"></i>
                        <p class="mt-2">Video preview will appear here</p>
                    </div>
                </div>
            `;
        }
    });

    // Initialize preview with current video
    document.getElementById('video_link').dispatchEvent(new Event('input'));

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
