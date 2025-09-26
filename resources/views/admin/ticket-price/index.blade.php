@extends('admin.layouts.stateDashboardLayout')
@section('title', 'Edit Ticket Price')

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
                        <h4 class="mb-sm-0">Edit Ticket Price</h4>
                        <div class="page-title-right">
                            <span class="text-muted">Update your ticket price information</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Ticket Price Information</h4>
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

                            <form action="{{ route('admin.ticketPriceStore') }}" method="POST">
                                @csrf
                                
                                <div class="row">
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
                                            <input type="hidden" id="description" name="description">
                                            <div class="form-text">
                                                Maximum 10000 characters
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Hindi Description -->
                                    <div class="col-12">
                                        <div class="mb-4">
                                            <label class="form-label">
                                                Description (Hindi)
                                            </label>
                                            <small style="color: #666;">
                                                (Content will be saved in the font size you select. Please choose the appropriate size before typing.)
                                            </small>
                                            <div id="summernote_hindi"></div>
                                            <input type="hidden" id="description_hindi" name="description_hindi">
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
                                                {{ $ticketPrice ? 'Update Ticket Price' : 'Create Ticket Price' }}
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
            placeholder: 'Enter your English ticket price content here...',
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
                    $('#description').val(contents);
                }
            }
        });

        // Initialize Summernote for Hindi
        $('#summernote_hindi').summernote({
            height: 300,
            placeholder: 'Enter your Hindi ticket price content here...',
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
                    $('#description_hindi').val(contents);
                }
            }
        });

        // Load existing content if available
        @if($ticketPrice)
            @if($ticketPrice->description)
                $('#summernote_english').summernote('code', '{!! addslashes($ticketPrice->description) !!}');
            @endif
            @if($ticketPrice->description_hindi)
                $('#summernote_hindi').summernote('code', '{!! addslashes($ticketPrice->description_hindi) !!}');
            @endif
        @endif

        // Form submission
        $('form').on('submit', function(e) {
            // Update hidden fields with Summernote content
            $('#description').val($('#summernote_english').summernote('code'));
            $('#description_hindi').val($('#summernote_hindi').summernote('code'));
        });
    });

    // Reset form function
    function resetForm() {
        $('#summernote_english').summernote('reset');
        $('#summernote_hindi').summernote('reset');
        $('#description').val('');
        $('#description_hindi').val('');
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
