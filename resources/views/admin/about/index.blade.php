@extends('admin.layouts.stateDashboardLayout')
@section('title', 'About Us Management')

@section('styles')
<!-- Summernote CSS -->
<!-- <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs4.min.css" rel="stylesheet"> -->
 <link rel="stylesheet" href="{{ asset('admin-assets/css/sweetalert2.min.css') }}">
 <!-- <link rel="stylesheet" href="{{ asset('admin-assets/css/plugins/summernote/summernote-lite.min.css') }}"> -->
 <link rel="stylesheet" href="{{ asset('admin-assets/js/summernote/summernote-lite.min.css') }}">
 <link rel="stylesheet" href="{{ asset('admin-assets/js/summernote/summernote-custom.css') }}">

<style>
    .note-editor {
        border: 1px solid #e3e6f0;
        border-radius: 0.35rem;
    }

    .note-editor i{
        color:#1a1a1a !important;
    }
    
    .note-toolbar {
        background-color: #f8f9fc;
        border-bottom: 1px solid #e3e6f0;
    }
    
    .form-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.5rem;
    }
    
    .form-text {
        font-size: 0.875rem;
        color: #6c757d;
    }
    
    .text-muted {
        font-size: 0.875rem;
        color: #6c757d;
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
                        <h4 class="mb-sm-0">About Us Management</h4>
                        <div class="page-title-right">
                            <span class="text-muted">Update your organization's Introduction content</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">About Us Content</h4>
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

                            <form action="{{ route('admin.aboutUsStore') }}" method="POST">
                                @csrf
                                
                                <div class="row">
                                    <!-- English Title -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="heading_english" class="form-label">
                                                Title (English) <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" 
                                                   class="form-control @error('heading_english') is-invalid @enderror" 
                                                   id="heading_english" 
                                                   name="heading_english" 
                                                   value="{{ old('heading_english', $introduction->heading_english ?? '') }}"
                                                   placeholder="Enter heading in English">
                                            <div class="form-text">
                                                Maximum 200 characters
                                            </div>
                                            @error('heading_english')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Hindi Title -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="heading_hindi" class="form-label">
                                                Title (Hindi) <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" 
                                                   class="form-control @error('heading_hindi') is-invalid @enderror" 
                                                   id="heading_hindi" 
                                                   name="heading_hindi" 
                                                   value="{{ old('heading_hindi', $introduction->heading_hindi ?? '') }}"
                                                   placeholder="Enter heading in Hindi">
                                            <div class="form-text">
                                                Maximum 200 characters
                                            </div>
                                            @error('heading_hindi')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- English Description -->
                                    <div class="col-12">
                                        <div class="mb-4">
                                            <label class="form-label">
                                                Description (English) <span class="text-danger">*</span>
                                            </label>
                                        </div>
                                        <small style="color: #666;">
                                            (Content will be saved in the font size you select. Please choose the appropriate size before typing.)
                                        </small>
                                            <div id="summernote_english"></div>
                                            <input type="hidden" id="introduction_english" name="introduction_english">
                                            <div class="form-text">
                                                Maximum 5000 characters
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Hindi Description -->
                                    <div class="col-12">
                                        <div class="mb-4">
                                            <label class="form-label">
                                                Description (Hindi) <span class="text-danger">*</span>
                                            </label>
                                            <small style="color: #666;">
                                                (Content will be saved in the font size you select. Please choose the appropriate size before typing.)
                                            </small>
                                            <div id="summernote_hindi"></div>
                                            <input type="hidden" id="introduction_hindi" name="introduction_hindi">
                                            <div class="form-text">
                                                Maximum 10000 characters
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="row">
                                    <div class="col-12">
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="ri-save-line"></i> 
                                                {{ $introduction ? 'Update About Us' : 'Create About Us' }}
                                            </button>
                                            <button type="button" class="btn btn-secondary" onclick="resetForm()">
                                                <i class="ri-refresh-line"></i> Reset Form
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- Summernote JS -->
<!-- <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs4.min.js"></script> -->
<script src="{{ asset('admin-assets/js/summernote/summernote-lite.min.js') }}"></script>
<script src="{{ asset('admin-assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ asset('admin-assets/js/summernote/summernote-custom.js') }}"></script>

<script>
    $(document).ready(function() {
        // Initialize Summernote for English
        $('#summernote_english').summernote({
            height: 300,
            placeholder: 'Enter your English introduction content here...',
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['fontname', ['fontname']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ],
            callbacks: {
                onChange: function(contents, $editable) {
                    $('#introduction_english').val(contents);
                }
            }
        });

        // Initialize Summernote for Hindi
        $('#summernote_hindi').summernote({
            height: 300,
            placeholder: 'Enter your Hindi introduction content here...',
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['fontname', ['fontname']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ],
            callbacks: {
                onChange: function(contents, $editable) {
                    $('#introduction_hindi').val(contents);
                }
            }
        });

        // Load existing content into Summernote editors
        @if($introduction)
            $('#summernote_english').summernote('code', {!! json_encode($introduction->introduction_english) !!});
            $('#summernote_hindi').summernote('code', {!! json_encode($introduction->introduction_hindi) !!});
        @endif

        // Form submission handler
        $('form').on('submit', function(e) {
            // Sync Summernote content to hidden fields
            $('#introduction_english').val($('#summernote_english').summernote('code'));
            $('#introduction_hindi').val($('#summernote_hindi').summernote('code'));
        });
    });

    // Reset form function
    function resetForm() {
        if (confirm('Are you sure you want to reset the form? All changes will be lost.')) {
            $('#summernote_english').summernote('reset');
            $('#summernote_hindi').summernote('reset');
            $('form')[0].reset();
        }
    }

    // Session flash messages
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
