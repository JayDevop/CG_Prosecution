@extends('admin.layouts.stateDashboardLayout')
@section('title', 'View Slider')

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">View Slider</h4>
                        <div class="page-title-right">
                            <a href="{{ route('admin.sliderList') }}" class="btn btn-secondary">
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
                            <h4 class="card-title mb-0">Slider Details</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Description (English)</label>
                                        <div class="p-3 bg-light rounded">
                                            {{ $carouselSlider->description_e ?? 'N/A' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Description (Hindi)</label>
                                        <div class="p-3 bg-light rounded">
                                            {{ $carouselSlider->description_h ?? 'N/A' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Created Date</label>
                                        <div class="p-3 bg-light rounded">
                                            {{ $carouselSlider->created_at ? $carouselSlider->created_at->format('d M Y') : 'N/A' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Last Updated</label>
                                        <div class="p-3 bg-light rounded">
                                            {{ $carouselSlider->updated_at ? $carouselSlider->updated_at->format('d M Y H:i') : 'N/A' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Created By</label>
                                        <div class="p-3 bg-light rounded">
                                            User ID: {{ $carouselSlider->created_by ?? 'N/A' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Updated By</label>
                                        <div class="p-3 bg-light rounded">
                                            User ID: {{ $carouselSlider->updated_by ?? 'N/A' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Created IP</label>
                                        <div class="p-3 bg-light rounded">
                                            {{ $carouselSlider->created_ip ?? 'N/A' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Updated IP</label>
                                        <div class="p-3 bg-light rounded">
                                            {{ $carouselSlider->updated_ip ?? 'N/A' }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.sliderEdit', $carouselSlider) }}" class="btn btn-warning">
                                            <i class="ri-edit-line"></i> Edit Slider
                                        </a>
                                        <a href="{{ route('admin.sliderList') }}" class="btn btn-secondary">
                                            <i class="ri-arrow-left-line"></i> Back to List
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Slider Image</h4>
                        </div>
                        <div class="card-body">
                            @if($carouselSlider->filepath)
                                <div class="text-center">
                                    <img src="{{ route('slider.show', $carouselSlider->filepath) }}" 
                                         alt="Slider Image" 
                                         style="max-width: 100%; height: auto; border-radius: 4px;">
                                </div>
                                <div class="mt-3">
                                    <a href="{{ route('slider.show', $carouselSlider->filepath) }}" 
                                       target="_blank" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="ri-external-link-line"></i> View Full Size
                                    </a>
                                </div>
                            @else
                                <div class="text-center">
                                    <div class="border rounded p-4" style="min-height: 200px; display: flex; align-items: center; justify-content: center;">
                                        <div class="text-muted">
                                            <i class="ri-image-line" style="font-size: 48px;"></i>
                                            <p class="mt-2">No image available</p>
                                        </div>
                                    </div>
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
