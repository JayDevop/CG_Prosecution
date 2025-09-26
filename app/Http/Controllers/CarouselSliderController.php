<?php

namespace App\Http\Controllers;

use App\Models\CarouselSlider;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarouselSliderController extends Controller
{
    protected $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sliders = CarouselSlider::orderBy('created_at', 'desc')->get();
        return view('admin.slider.index', compact('sliders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.slider.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'slider_image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'description_e' => 'nullable|string|max:1000',
            'description_h' => 'nullable|string|max:1000',
        ]);

        try {
            // Upload the image
            $uploadResult = $this->fileUploadService->upload(
                $request->file('slider_image'),
                'sliders',
                'custom_private',
                'Slider_'
            );

            // Create slider record
            CarouselSlider::create([
                'filepath' => $uploadResult['file_path'],
                'description_e' => $request->description_e,
                'description_h' => $request->description_h,
                'created_by' => session('user_id'),
                'created_ip' => $request->ip(),
            ]);

            session()->flash('status', 'success');
            session()->flash('statusMsg', 'Slider uploaded successfully!');
            return redirect()->route('admin.sliderList');

        } catch (\Exception $e) {
            // Rollback uploaded files on error
            $this->fileUploadService->rollbackUploads('custom_private');
            session()->flash('status', 'danger');
            session()->flash('statusMsg', 'Failed to upload slider: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(CarouselSlider $carouselSlider)
    {
        return view('admin.slider.show', compact('carouselSlider'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CarouselSlider $carouselSlider)
    {
        return view('admin.slider.edit', compact('carouselSlider'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CarouselSlider $carouselSlider)
    {
        $request->validate([
            'slider_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'description_e' => 'nullable|string|max:1000',
            'description_h' => 'nullable|string|max:1000',
        ]);

        try {
            $data = [
                'description_e' => $request->description_e,
                'description_h' => $request->description_h,
                'updated_by' => session('user_id'),
                'updated_ip' => $request->ip(),
            ];

            // Handle image upload if provided
            if ($request->hasFile('slider_image')) {
                // Delete old image
                if ($carouselSlider->filepath && Storage::disk('custom_private')->exists($carouselSlider->filepath)) {
                    Storage::disk('custom_private')->delete($carouselSlider->filepath);
                }

                // Upload new image
                $uploadResult = $this->fileUploadService->upload(
                    $request->file('slider_image'),
                    'sliders',
                    'custom_private',
                    'Slider_'
                );

                $data['filepath'] = $uploadResult['file_path'];
            }

            $carouselSlider->update($data);

            session()->flash('status', 'success');
            session()->flash('statusMsg', 'Slider updated successfully!');
            return redirect()->route('admin.sliderList');

        } catch (\Exception $e) {
            session()->flash('status', 'danger');
            session()->flash('statusMsg', 'Failed to update slider: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CarouselSlider $carouselSlider)
    {
        try {
            // Delete the image file
            if ($carouselSlider->filepath && Storage::disk('custom_private')->exists($carouselSlider->filepath)) {
                Storage::disk('custom_private')->delete($carouselSlider->filepath);
            }

            $carouselSlider->delete();

            session()->flash('status', 'success');
            session()->flash('statusMsg', 'Slider has been deleted successfully!');
            return redirect()->route('admin.sliderList');

        } catch (\Exception $e) {
            session()->flash('status', 'danger');
            session()->flash('statusMsg', 'Failed to delete slider: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Serve stored slider images securely from custom_private disk
     */
    public function showImage($path)
    {
        $filePath = Storage::disk('custom_private')->path($path);

        if (!file_exists($filePath)) {
            abort(404);
        }

        return response()->file($filePath);
    }
}
