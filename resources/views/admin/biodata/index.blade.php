@extends('admin.layouts.stateDashboardLayout')
@section('title', 'Biodata Management')

@section('styles')
<style>
    .table th {
        background-color: #f8f9fa;
        border-color: #dee2e6;
        font-weight: 600;
        color: #495057;
    }
    
    .table td {
        vertical-align: middle;
        border-color: #dee2e6;
    }
    
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
    }
    
    .btn-group .btn {
        margin-right: 2px;
    }
    
    .btn-group .btn:last-child {
        margin-right: 0;
    }
    
    .img-thumbnail {
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
    }
    
    .badge {
        font-size: 0.75rem;
    }
</style>
@endsection

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Biodata Management</h4>
                        <div class="page-title-right">
                            <a href="{{ route('admin.biodataCreate') }}" class="btn btn-primary">
                                <i class="ri-add-line"></i> Add New Biodata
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
                            <h4 class="card-title mb-0">Biodata List</h4>
                        </div>
                        <div class="card-body">
                            @if($biodatas->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th width="5%">#</th>
                                                <th width="15%">Image</th>
                                                <th width="20%">Full Name (English)</th>
                                                <th width="20%">Full Name (Hindi)</th>
                                                <th width="15%">Designation</th>
                                                <th width="10%">Created Date</th>
                                                <th width="15%">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($biodatas as $index => $biodata)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>
                                                        @if($biodata->image_path)
                                                            <img src="{{ route('biodata.image', $biodata->image_path) }}" 
                                                                 alt="{{ $biodata->fullname_english }}" 
                                                                 class="img-thumbnail" 
                                                                 style="width: 60px; height: 60px; object-fit: cover;">
                                                        @else
                                                            <div class="bg-light d-flex align-items-center justify-content-center rounded" 
                                                                 style="width: 60px; height: 60px;">
                                                                <i class="ri-user-line text-muted"></i>
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="fw-semibold">{{ $biodata->fullname_english }}</div>
                                                        @if($biodata->office)
                                                            <small class="text-muted">{{ $biodata->office }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($biodata->fullname_hindi)
                                                            <div>{{ $biodata->fullname_hindi }}</div>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($biodata->designation)
                                                            <span class="badge bg-primary">{{ $biodata->designation }}</span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <small>{{ $biodata->created_at->format('d M Y H:i') }}</small>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="{{ route('admin.biodataShow', $biodata) }}" 
                                                               class="btn btn-sm btn-info" 
                                                               title="View">
                                                                <i class="ri-eye-line"></i>
                                                            </a>
                                                            <a href="{{ route('admin.biodataEdit', $biodata) }}" 
                                                               class="btn btn-sm btn-warning" 
                                                               title="Edit">
                                                                <i class="ri-edit-line"></i>
                                                            </a>
                                                            <button type="button" 
                                                                    class="btn btn-sm btn-danger delete-biodata-btn" 
                                                                    title="Delete"
                                                                    data-biodata-id="{{ $biodata->id }}"
                                                                    data-biodata-name="{{ $biodata->fullname_english }}">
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
                                <div class="text-center py-5">
                                    <div class="mb-3">
                                        <i class="ri-user-line" style="font-size: 64px; color: #ccc;"></i>
                                    </div>
                                    <h5 class="text-muted">No biodata found</h5>
                                    <p class="text-muted">Start by adding your first biodata entry.</p>
                                    <a href="{{ route('admin.biodataCreate') }}" class="btn btn-primary">
                                        <i class="ri-add-line"></i> Add New Biodata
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
        const deleteButtons = document.querySelectorAll('.delete-biodata-btn');
        
        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                const biodataId = this.getAttribute('data-biodata-id');
                const biodataName = this.getAttribute('data-biodata-name');
                
                Swal.fire({
                    title: 'Are you sure?',
                    text: `You are about to delete biodata: "${biodataName}"`,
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
                            text: 'Please wait while we delete the biodata.',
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
                        form.action = `{{ url('admin/biodata') }}/${biodataId}`;
                        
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
