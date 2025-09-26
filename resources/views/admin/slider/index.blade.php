@extends('admin.layouts.stateDashboardLayout')
@section('title', 'Slider Management')

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Slider Management</h4>
                        <div class="page-title-right">
                            <a href="{{ route('admin.sliderCreate') }}" class="btn btn-primary">
                                <i class="ri-add-line"></i> Add New Slider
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
                            <h4 class="card-title mb-0">Slider List</h4>
                        </div>
                        <div class="card-body">
                            @if($sliders->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Image</th>
                                                <th>Description (English)</th>
                                                <th>Description (Hindi)</th>
                                                <th>Created Date</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($sliders as $index => $slider)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>
                                                        @if($slider->filepath)
                                                            <img src="{{ route('slider.show', $slider->filepath) }}" 
                                                                 alt="Slider Image" 
                                                                 style="width: 100px; height: 60px; object-fit: cover; border-radius: 4px;">
                                                        @else
                                                            <span class="text-muted">No Image</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis;">
                                                            {{ $slider->description_e ?? 'N/A' }}
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis;">
                                                            {{ $slider->description_h ?? 'N/A' }}
                                                        </div>
                                                    </td>
                                                    <td>{{ $slider->created_at ? $slider->created_at->format('d M Y H:i') : 'N/A' }}</td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="{{ route('admin.sliderShow', $slider) }}" 
                                                               class="btn btn-sm btn-info" 
                                                               title="View">
                                                                <i class="ri-eye-line"></i>
                                                            </a>
                                                            <a href="{{ route('admin.sliderEdit', $slider) }}" 
                                                               class="btn btn-sm btn-warning" 
                                                               title="Edit">
                                                                <i class="ri-edit-line"></i>
                                                            </a>
                                                            <button type="button" 
                                                                    class="btn btn-sm btn-danger delete-slider-btn" 
                                                                    title="Delete"
                                                                    data-slider-id="{{ $slider->id }}"
                                                                    data-slider-description="{{ $slider->description_e ?? 'No description' }}">
                                                                <i class="ri-delete-bin-line"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <div class="mb-3">
                                        <i class="ri-image-line" style="font-size: 48px; color: #ccc;"></i>
                                    </div>
                                    <h5 class="text-muted">No sliders found</h5>
                                    <p class="text-muted">Start by adding your first slider.</p>
                                    <a href="{{ route('admin.sliderCreate') }}" class="btn btn-primary">
                                        <i class="ri-add-line"></i> Add New Slider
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
    .delete-slider-btn:hover {
        transform: scale(1.05);
        transition: transform 0.2s ease;
    }
    
    .btn-group .btn {
        margin-right: 2px;
    }
    
    .btn-group .btn:last-child {
        margin-right: 0;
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
        const deleteButtons = document.querySelectorAll('.delete-slider-btn');
        
        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                const sliderId = this.getAttribute('data-slider-id');
                const sliderDescription = this.getAttribute('data-slider-description');
                
                Swal.fire({
                    title: 'Are you sure?',
                    text: `You are about to delete slider: "${sliderDescription}"`,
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
                            text: 'Please wait while we delete the slider.',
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
                        form.action = `{{ url('admin/sliders') }}/${sliderId}`;
                        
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
