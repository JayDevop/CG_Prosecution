@extends('admin.layouts.stateDashboardLayout')

@section('title', 'Edit CM Profile')

@section('styles')
    <style>
        /* Custom styles for proper layout */
        .main-content {
            margin-left: 0;
            padding: 0;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }

        .page-content {
            padding: 1.5rem;
            margin-left: 0;
            width: 100%;
        }

        /* Fix sidebar overlap issues */
        @media (min-width: 992px) {
            .main-content {
                margin-left: 260px;
                /* Large sidebar width */
            }
        }

        /* Additional fix for sidebar overlap */
        body[data-sidebar-size="lg"] .main-content {
            margin-left: 260px;
        }

        /* When sidebar is collapsed */
        body[data-sidebar-size="sm"] .main-content {
            margin-left: 70px;
        }

        @media (max-width: 991.98px) {
            .main-content {
                margin-left: 0;
            }
        }

        /* Ensure content doesn't get hidden behind sidebar */
        .container-fluid {
            padding-left: 1rem;
            padding-right: 1rem;
            margin-left: 0;
            width: 100%;
        }

        .card {
            margin-bottom: 1.5rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        /* Force proper positioning */
        body {
            overflow-x: hidden;
        }

        /* Ensure the content area is properly positioned */
        .content-page {
            margin-left: 0;
            padding: 0;
        }

        /* Additional fixes for sidebar overlap */
        @media (min-width: 992px) {
            .content-page {
                margin-left: 260px;
            }
        }

        body[data-sidebar-size="lg"] .content-page {
            margin-left: 260px;
        }

        body[data-sidebar-size="sm"] .content-page {
            margin-left: 70px;
        }

        @media (max-width: 991.98px) {
            .content-page {
                margin-left: 0;
            }
        }
    </style>
@endsection

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Edit CM Profile</h4>
                </div>
                <div class="card-body">
                    @if (!empty($cmProfile))
                        <form method="POST" id="saveCMProfileForm" action="{{ route('saveCMProfile') }}"
                            enctype="multipart/form-data">
                            @csrf

                            <input type="hidden" id="cmId" name="cmId" value="{{ $cmProfile->id }}">
                            
                            <!-- Designation Display (Read-only) -->
                            @if(!empty($cmProfile->designation))
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label class="form-label">Designation</label>
                                    <div class="form-control-plaintext bg-light p-2 rounded border">
                                        <strong>{{ $cmProfile->designation }}</strong>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="cm_name_en">Name in English</label>
                                    <input type="text" id="cm_name_en" name="cm_name_en" class="form-control"
                                        placeholder="Enter Name in English"
                                        value="{{ old('cm_name_en', $cmProfile->cm_name_en ?? '') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="cm_name_hi">Name in Hindi</label>
                                    <input type="text" id="cm_name_hi" name="cm_name_hi" class="form-control"
                                        placeholder="Enter Name in Hindi"
                                        value="{{ old('cm_name_hi', $cmProfile->cm_name_hi ?? '') }}">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label class="form-label" for="message">Message (Optional)</label>
                                    <textarea id="message" name="message" class="form-control" 
                                        rows="3" placeholder="Enter any additional message or notes">{{ old('message', $cmProfile->message ?? '') }}</textarea>
                                </div>
                            </div>

                            <div class="row mb-3" id="cm-div">
                                <div class="col-md-6">
                                    <label class="form-label" for="myDate">Term Start Date</label>
                                    <input type="text" id="termStartDate" name="termStartDate"
                                        class="form-control" value="{{ $cmProfile->term_start_date }}" disabled>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="uploadFile">Upload Image</label>
                                    <input class="form-control" id="uploadFile" name="upload_file"
                                        type="file">
                                    <div id="uploadFileError" class="text-danger" style="display: none;"></div>
                                </div>
                            </div>

                            <br>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    @php
                                        $imagePath = route(
                                            'file.profile.image',
                                            base64_encode($cmImagePath),
                                        );
                                    @endphp
                                    @if (empty($imagePath))
                                        <div id="noPreview" class="text-muted">No preview available</div>
                                    @endif
                                    <img id="preview" src="{{ isset($cmImagePath) ? $imagePath : '#' }}"
                                        alt="Image Preview"
                                        style="{{ isset($imagePath) ? '' : 'display:none;' }}">
                                </div>
                            </div>
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" id="termEndDate"
                                    name="termEndDate">
                                <label class="form-check-label ms-2" for="termEndDate">
                                    In-active this profile
                                </label>
                            </div>

                            <div id="datePickerContainer" style="display: none; margin-top: 0.5rem;">
                                <label class="form-check-label ms-2" for="conditionalDatePicker">
                                    End Term Date
                                    <input type="date" class="form-control" id="conditionalDatePicker"
                                        name="conditionalDatePicker" value="{{ old('date', date('Y-m-d')) }}"
                                        onfocus="this.showPicker?.()">
                            </div>
                            <br><br>
                            <div class="row">
                                <div class="col-md-12 text-start">
                                    <button type="submit" id="updateProfile"
                                        class="btn btn-primary">Update</button>
                                    <a href="{{ route('showCMProfile') }}" class="btn btn-secondary ms-2">Cancel</a>
                                </div>
                            </div>
                        </form>
                    @else
                        <div class="alert alert-danger">
                            Profile not found.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, JavaScript running...');
    
    // Image preview functionality
    const uploadFile = document.getElementById('uploadFile');
    const preview = document.getElementById('preview');
    const noPreview = document.getElementById('noPreview');

    if (uploadFile) {
        uploadFile.addEventListener('change', function(e) {
            const file = e.target.files[0];
            
            if (file) {
                // Validate file type
                if (!file.type.startsWith('image/')) {
                    Swal.fire('Error', 'Please select a valid image file.', 'error');
                    uploadFile.value = '';
                    return;
                }

                // Validate file size (5MB max)
                if (file.size > 5 * 1024 * 1024) {
                    Swal.fire('Error', 'File size must be less than 5MB.', 'error');
                    uploadFile.value = '';
                    return;
                }

                // Create object URL for preview
                const objectUrl = URL.createObjectURL(file);
                preview.src = objectUrl;
                preview.style.display = 'block';
                noPreview.style.display = 'none';

                // Clean up memory once loaded
                preview.onload = () => URL.revokeObjectURL(objectUrl);
            } else {
                preview.style.display = 'none';
                preview.src = '#';
                noPreview.style.display = 'block';
            }
        });
    }

    // Term end date checkbox functionality
    console.log('Setting up term end date functionality...');
    
    // Try multiple ways to get the elements
    const termEndDateCheckbox = document.getElementById('termEndDate');
    const datePickerContainer = document.getElementById('datePickerContainer');
    
    // Also try querySelector
    const termEndDateCheckbox2 = document.querySelector('#termEndDate');
    const datePickerContainer2 = document.querySelector('#datePickerContainer');

    console.log('getElementById - Checkbox:', termEndDateCheckbox);
    console.log('getElementById - Container:', datePickerContainer);
    console.log('querySelector - Checkbox:', termEndDateCheckbox2);
    console.log('querySelector - Container:', datePickerContainer2);

    // Try both approaches
    const checkbox = termEndDateCheckbox || termEndDateCheckbox2;
    const container = datePickerContainer || datePickerContainer2;

    console.log('Final checkbox:', checkbox);
    console.log('Final container:', container);

    if (checkbox && container) {
        console.log('Elements found, adding event listener');
        
        // Try multiple event listener approaches
        checkbox.addEventListener('change', function() {
            console.log('Change event fired! Checked:', this.checked);
            if (this.checked) {
                container.style.display = 'block';
                container.style.visibility = 'visible';
                console.log('Date picker should be visible now');
                console.log('Container display:', container.style.display);
            } else {
                container.style.display = 'none';
                container.style.visibility = 'hidden';
                console.log('Date picker should be hidden now');
            }
        });
        
        // Also try click event
        checkbox.addEventListener('click', function() {
            console.log('Click event fired! Checked:', this.checked);
        });
        
    } else {
        console.log('ERROR: Elements not found!');
        console.log('Checkbox:', checkbox);
        console.log('Container:', container);
        
        // Try to find all checkboxes
        const allCheckboxes = document.querySelectorAll('input[type="checkbox"]');
        console.log('All checkboxes found:', allCheckboxes);
        
        // Try to find all divs with id containing 'date'
        const allDateDivs = document.querySelectorAll('div[id*="date"]');
        console.log('All date divs found:', allDateDivs);
    }

    // Test if we can manually show the date picker
    setTimeout(function() {
        console.log('Testing manual show/hide...');
        if (datePickerContainer) {
            datePickerContainer.style.display = 'block';
            setTimeout(function() {
                datePickerContainer.style.display = 'none';
            }, 2000);
        }
    }, 1000);

    // Form submission with AJAX
    const form = document.getElementById('saveCMProfileForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitBtn = document.getElementById('updateProfile');
            
            // Disable submit button
            submitBtn.disabled = true;
            submitBtn.textContent = 'Updating...';
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status) {
                    Swal.fire({
                        title: 'Success!',
                        text: data.message,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = '{{ route("showCMProfile") }}';
                    });
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error', 'An error occurred while updating the profile.', 'error');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Update';
            });
        });
    }
});
</script>
        </div>
    </div>
</div>
@endsection
