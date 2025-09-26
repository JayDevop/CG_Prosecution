@extends('admin.layouts.stateDashboardLayout')
@section('title', '')

@section('styles')

@endsection

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <h4>{{ $mode === 'view' ? 'View Image' : 'Edit Image' }}</h4>

                <form action="{{ route('gallery.update', $image->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Image Title</label>
                        <input type="text" name="image_title" class="form-control"
                            value="{{ old('image_title', $image->image_title) }}" {{ $mode === 'view' ? 'readonly' : '' }}>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Current Image</label><br>
                        <img src="{{ route('gallery.show', $image->file_url) }}" alt="{{ $image->image_title }}"
                            style="height:100px;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Replace Image (optional)</label>
                        <input type="file" name="image_file" class="form-control"
                            {{ $mode === 'view' ? 'disabled' : '' }}>
                    </div>

                    {{-- Show update button only in edit mode --}}
                    @if ($mode === 'edit')
                        <button type="submit" class="btn btn-success">Update</button>
                    @endif
                    <a href="{{ route('gallery.list') }}" class="btn btn-secondary">Back</a>
                </form>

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
