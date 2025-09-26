@extends('admin.layouts.stateDashboardLayout')
@section('title', 'View Biodata')

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">View Biodata</h4>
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
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Biodata Details</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Full Name (English)</label>
                                        <div class="p-3 bg-light rounded">
                                            {{ $biodataOfficerCurator->fullname_english }}
                                        </div>
                                    </div>
                                </div>

                                @if($biodataOfficerCurator->fullname_hindi)
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Full Name (Hindi)</label>
                                            <div class="p-3 bg-light rounded">
                                                {{ $biodataOfficerCurator->fullname_hindi }}
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if($biodataOfficerCurator->designation)
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Designation</label>
                                            <div class="p-3 bg-light rounded">
                                                {{ $biodataOfficerCurator->designation }}
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                 @if($biodataOfficerCurator->designation_hindi)
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Designation (Hindi)</label>
                                            <div class="p-3 bg-light rounded">
                                                {{ $biodataOfficerCurator->designation_hindi }}
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if($biodataOfficerCurator->office)
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Office</label>
                                            <div class="p-3 bg-light rounded">
                                                {{ $biodataOfficerCurator->office }}
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if($biodataOfficerCurator->email)
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Email</label>
                                            <div class="p-3 bg-light rounded">
                                                <a href="mailto:{{ $biodataOfficerCurator->email }}"
                                                   class="text-decoration-none">
                                                    {{ $biodataOfficerCurator->email }}
                                                    <i class="ri-mail-line ms-1"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Created Date</label>
                                        <div class="p-3 bg-light rounded">
                                            {{ $biodataOfficerCurator->created_at ? $biodataOfficerCurator->created_at->format('d M Y H:i') : 'N/A' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Last Updated</label>
                                        <div class="p-3 bg-light rounded">
                                            {{ $biodataOfficerCurator->updated_at ? $biodataOfficerCurator->updated_at->format('d M Y H:i') : 'N/A' }}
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
                            <h4 class="card-title mb-0">Profile Image</h4>
                        </div>
                        <div class="card-body">
                            @if($biodataOfficerCurator->image_path)
                                <div class="text-center">
                                    <img src="{{ route('biodata.image', $biodataOfficerCurator->image_path) }}"
                                         alt="{{ $biodataOfficerCurator->fullname_english }}"
                                         class="img-fluid rounded"
                                         style="max-height: 300px; width: 100%; object-fit: cover;">
                                    <p class="mt-2 small text-muted">{{ $biodataOfficerCurator->image_name }}</p>
                                </div>
                            @else
                                <div class="text-center">
                                    <div class="border rounded p-4" style="min-height: 200px; display: flex; align-items: center; justify-content: center;">
                                        <div class="text-muted">
                                            <i class="ri-user-line" style="font-size: 64px;"></i>
                                            <p class="mt-2">No image available</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if($biodataOfficerCurator->file_path)
                        <div class="card mt-3">
                            <div class="card-header">
                                <h4 class="card-title mb-0">Biodata File</h4>
                            </div>
                            <div class="card-body">
                                <div class="text-center">
                                    <div class="border rounded p-4">
                                        <i class="ri-file-line" style="font-size: 48px; color: #6c757d;"></i>
                                        <p class="mt-2 mb-0">{{ $biodataOfficerCurator->file_name }}</p>
                                        <a href="{{ route('biodata.file', $biodataOfficerCurator->file_path) }}"
                                           target="_blank"
                                           class="btn btn-primary mt-2">
                                            <i class="ri-download-line"></i> Download File
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="card mt-3">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Actions</h4>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('admin.biodataEdit', $biodataOfficerCurator) }}"
                                   class="btn btn-warning">
                                    <i class="ri-edit-line"></i> Edit Biodata
                                </a>
                                <button type="button"
                                        class="btn btn-danger delete-biodata-btn"
                                        data-biodata-id="{{ $biodataOfficerCurator->id }}"
                                        data-biodata-name="{{ $biodataOfficerCurator->fullname_english }}">
                                    <i class="ri-delete-bin-line"></i> Delete Biodata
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
                                        <span class="fw-semibold">#{{ $biodataOfficerCurator->id }}</span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Created By:</span>
                                        <span class="fw-semibold">{{ $biodataOfficerCurator->created_by ?? 'N/A' }}</span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Updated By:</span>
                                        <span class="fw-semibold">{{ $biodataOfficerCurator->updated_by ?? 'N/A' }}</span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Created IP:</span>
                                        <span class="fw-semibold">{{ $biodataOfficerCurator->created_ip ?? 'N/A' }}</span>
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
        const deleteButton = document.querySelector('.delete-biodata-btn');

        if (deleteButton) {
            deleteButton.addEventListener('click', function() {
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
        }
    });
</script>
@endsection
