@extends('admin.layouts.stateDashboardLayout')
@section('title', 'Director General\'s Message')

@section('styles')
<!-- Summernote CSS -->
<link rel="stylesheet" href="{{ asset('admin-assets/css/sweetalert2.min.css') }}">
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
    
    .note-editor .note-toolbar {
        background-color: #f8f9fa;
        border-bottom: 1px solid #e3e6f0;
        border-radius: 0.35rem 0.35rem 0 0;
    }
    
    .note-editor .note-editing-area .note-editable {
        background-color: #fff;
        border-radius: 0 0 0.35rem 0.35rem;
    }
    
    .form-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.5rem;
    }
    
    .card-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #e3e6f0;
    }
    
    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
    }
    
    .btn-primary:hover {
        background-color: #0056b3;
        border-color: #004085;
    }
    
    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
    }
    
    .btn-secondary:hover {
        background-color: #545b62;
        border-color: #4e555b;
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
                        <h4 class="mb-sm-0">Director General's Message</h4>
                        <div class="page-title-right">
                            <span class="text-muted">Update the Director General's message content</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Message Content</h4>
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

                            <form action="{{ route('admin.directorMessageStore') }}" method="POST">
                                @csrf

                                <div class="row">
                                    <!-- English Heading -->
                                    <div class="col-6">
                                        <div class="mb-4">
                                            <label class="form-label">
                                                Heading (English) <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" 
                                                   class="form-control @error('heading_english') is-invalid @enderror" 
                                                   id="heading_english" 
                                                   name="heading_english" 
                                                   value="{{ old('heading_english', $directorMessage->heading_english ?? '') }}"
                                                   placeholder="Enter heading in English"
                                                   required>
                                            <div class="form-text">
                                                Maximum 400 characters
                                            </div>
                                            @error('heading_english')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Hindi Heading -->
                                    <div class="col-6">
                                        <div class="mb-4">
                                            <label class="form-label">
                                                Heading (Hindi)
                                            </label>
                                            <input type="text" 
                                                   class="form-control @error('heading_hindi') is-invalid @enderror" 
                                                   id="heading_hindi" 
                                                   name="heading_hindi" 
                                                   value="{{ old('heading_hindi', $directorMessage->heading_hindi ?? '') }}"
                                                   placeholder="Enter heading in Hindi">
                                            <div class="form-text">
                                                Maximum 400 characters
                                            </div>
                                            @error('heading_hindi')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- English Message -->
                                    <div class="col-6">
                                        <div class="mb-4">
                                            <label class="form-label">
                                                Message (English) <span class="text-danger">*</span><br>
                                            </label>
                                            <small style="color: #666;">
                                                (Content will be saved in the font size you select. Please choose the appropriate size before typing.)
                                            </small>
                                            <div id="summernote_english"></div>
                                            <input type="hidden" id="message_english" name="message_english">
                                            <div class="form-text">
                                                Rich text editor for detailed message content
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Hindi Message -->
                                    <div class="col-6">
                                        <div class="mb-4">
                                            <label class="form-label">
                                                Message (Hindi)
                                            </label><br>
                                            <small style="color: #666;">
                                                (Content will be saved in the font size you select. Please choose the appropriate size before typing.)
                                            </small>
                                            <div id="summernote_hindi"></div>
                                            <input type="hidden" id="message_hindi" name="message_hindi">
                                            <div class="form-text">
                                                Rich text editor for detailed message content in Hindi
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="row">
                                    <div class="col-6">
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="ri-save-line"></i>
                                                {{ $directorMessage ? 'Update Message' : 'Create Message' }}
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
<script src="{{ asset('admin-assets/js/summernote/summernote-lite.min.js') }}"></script>
<script src="{{ asset('admin-assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ asset('admin-assets/js/summernote/summernote-custom.js') }}"></script>

<script>
    $(document).ready(function() {
        // Initialize Summernote for English
        $('#summernote_english').summernote({
            height: 300,
            placeholder: 'Enter your English message content here...',
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'strikethrough', 'subscript', 'superscript', 'clear']],
                ['fontname', ['fontname']],
                ['fontsize', ['fontsize']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video', 'hr', 'specialchar', 'emoji', 'checkbox', 'radio', 'dropdown', 'datetime', 'symbol', 'embed']],
                ['view', ['fullscreen', 'codeview', 'help']],
                ['misc', ['undo', 'redo']]
            ],
            callbacks: {
                onChange: function(contents, $editable) {
                    $('#message_english').val(contents);
                }
            }
        });

        // Initialize Summernote for Hindi
        $('#summernote_hindi').summernote({
            height: 300,
            placeholder: 'Enter your Hindi message content here...',
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'strikethrough', 'subscript', 'superscript', 'clear']],
                ['fontname', ['fontname']],
                ['fontsize', ['fontsize']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video', 'hr', 'specialchar', 'emoji', 'checkbox', 'radio', 'dropdown', 'datetime', 'symbol', 'embed']],
                ['view', ['fullscreen', 'codeview', 'help']],
                ['misc', ['undo', 'redo']]
            ],
            callbacks: {
                onChange: function(contents, $editable) {
                    $('#message_hindi').val(contents);
                }
            }
        });

        // Load existing content if available
        @if($directorMessage)
            @if($directorMessage->message_english)
                $('#summernote_english').summernote('code', '{!! addslashes($directorMessage->message_english) !!}');
            @endif
            @if($directorMessage->message_hindi)
                $('#summernote_hindi').summernote('code', '{!! addslashes($directorMessage->message_hindi) !!}');
            @endif
        @endif

        // Form submission
        $('form').on('submit', function(e) {
            // Update hidden fields with Summernote content
            $('#message_english').val($('#summernote_english').summernote('code'));
            $('#message_hindi').val($('#summernote_hindi').summernote('code'));
        });
    });

    // Reset form function
    function resetForm() {
        $('#summernote_english').summernote('reset');
        $('#summernote_hindi').summernote('reset');
        $('#message_english').val('');
        $('#message_hindi').val('');
        $('#heading_english').val('');
        $('#heading_hindi').val('');
    }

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
