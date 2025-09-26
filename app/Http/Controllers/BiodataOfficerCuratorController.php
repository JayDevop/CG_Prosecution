<?php

namespace App\Http\Controllers;

use App\Models\BiodataOfficerCurator;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BiodataOfficerCuratorController extends Controller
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
        $biodatas = BiodataOfficerCurator::orderBy('created_at', 'desc')->get();
        return view('admin.biodata.index', compact('biodatas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.biodata.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'fullname_english' => 'required|string|max:500',
            'fullname_hindi' => 'required|string|max:500',
            'designation' => 'required|string|max:100',
            'designation_hindi' => 'required|string|max:100',
            'office' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:40',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        try {
            $data = [
                'fullname_english' => $request->fullname_english,
                'fullname_hindi' => $request->fullname_hindi,
                'designation' => $request->designation,
                'designation_hindi' => $request->designation_hindi,
                'office' => $request->office,
                'email' => $request->email,
                'created_by' => session('user_id'),
                'created_ip' => $request->ip(),
            ];

            // Handle image upload
            if ($request->hasFile('image')) {
                try {
                    $imageResult = $this->fileUploadService->upload(
                        $request->file('image'),
                        'biodata/images',
                        'custom_private',
                        'Biodata_Image_'
                    );

                    $data['image_name'] = $imageResult['file_name'];
                    $data['image_path'] = $imageResult['file_path'];
                } catch (\Exception $e) {
                    $this->fileUploadService->rollbackUploads('custom_private');
                    return redirect()->back()->withInput()->with('error', 'Image upload failed: ' . $e->getMessage());
                }
            }

            // Handle file upload
            if ($request->hasFile('file')) {
                try {
                    $fileResult = $this->fileUploadService->upload(
                        $request->file('file'),
                        'biodata/files',
                        'custom_private',
                        'Biodata_File_'
                    );

                    $data['file_name'] = $fileResult['file_name'];
                    $data['file_path'] = $fileResult['file_path'];
                } catch (\Exception $e) {
                    $this->fileUploadService->rollbackUploads('custom_private');
                    return redirect()->back()->withInput()->with('error', 'File upload failed: ' . $e->getMessage());
                }
            }

            BiodataOfficerCurator::create($data);

            session()->flash('status', 'success');
            session()->flash('statusMsg', 'Biodata added successfully!');
            return redirect()->route('admin.biodataList');

        } catch (\Exception $e) {
            $this->fileUploadService->rollbackUploads('custom_private');
            session()->flash('status', 'danger');
            session()->flash('statusMsg', 'Failed to add biodata: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(BiodataOfficerCurator $biodataOfficerCurator)
    {
        return view('admin.biodata.show', compact('biodataOfficerCurator'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BiodataOfficerCurator $biodataOfficerCurator)
    {
        return view('admin.biodata.edit', compact('biodataOfficerCurator'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BiodataOfficerCurator $biodataOfficerCurator)
    {
        $request->validate([
            'fullname_english' => 'required|string|max:500',
            'fullname_hindi' => 'required|string|max:500',
            'designation' => 'required|string|max:100',
            'designation_hindi' => 'required|string|max:100',
            'office' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:40',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        try {
            $data = [
                'fullname_english' => $request->fullname_english,
                'fullname_hindi' => $request->fullname_hindi,
                'designation' => $request->designation,
                'designation_hindi' => $request->designation_hindi,
                'office' => $request->office,
                'email' => $request->email,
                'updated_by' => session('user_id'),
                'updated_ip' => $request->ip(),
            ];

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image
                if ($biodataOfficerCurator->image_path && Storage::disk('custom_private')->exists($biodataOfficerCurator->image_path)) {
                    Storage::disk('custom_private')->delete($biodataOfficerCurator->image_path);
                }

                try {
                    $imageResult = $this->fileUploadService->upload(
                        $request->file('image'),
                        'biodata/images',
                        'custom_private',
                        'Biodata_Image_'
                    );

                    $data['image_name'] = $imageResult['file_name'];
                    $data['image_path'] = $imageResult['file_path'];
                } catch (\Exception $e) {
                    return redirect()->back()->withInput()->with('error', 'Image upload failed: ' . $e->getMessage());
                }
            }

            // Handle file upload
            if ($request->hasFile('file')) {
                // Delete old file
                if ($biodataOfficerCurator->file_path && Storage::disk('custom_private')->exists($biodataOfficerCurator->file_path)) {
                    Storage::disk('custom_private')->delete($biodataOfficerCurator->file_path);
                }

                try {
                    $fileResult = $this->fileUploadService->upload(
                        $request->file('file'),
                        'biodata/files',
                        'custom_private',
                        'Biodata_File_'
                    );

                    $data['file_name'] = $fileResult['file_name'];
                    $data['file_path'] = $fileResult['file_path'];
                } catch (\Exception $e) {
                    return redirect()->back()->withInput()->with('error', 'File upload failed: ' . $e->getMessage());
                }
            }

            $biodataOfficerCurator->update($data);

            session()->flash('status', 'success');
            session()->flash('statusMsg', 'Biodata updated successfully!');
            return redirect()->route('admin.biodataList');

        } catch (\Exception $e) {
            session()->flash('status', 'danger');
            session()->flash('statusMsg', 'Failed to update biodata: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BiodataOfficerCurator $biodataOfficerCurator)
    {
        try {
            // Delete associated files
            if ($biodataOfficerCurator->image_path && Storage::disk('custom_private')->exists($biodataOfficerCurator->image_path)) {
                Storage::disk('custom_private')->delete($biodataOfficerCurator->image_path);
            }

            if ($biodataOfficerCurator->file_path && Storage::disk('custom_private')->exists($biodataOfficerCurator->file_path)) {
                Storage::disk('custom_private')->delete($biodataOfficerCurator->file_path);
            }

            $biodataOfficerCurator->delete();

            session()->flash('status', 'success');
            session()->flash('statusMsg', 'Biodata deleted successfully!');
            return redirect()->route('admin.biodataList');

        } catch (\Exception $e) {
            session()->flash('status', 'danger');
            session()->flash('statusMsg', 'Failed to delete biodata: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Serve biodata images securely
     */
    public function showImage($path)
    {
        $filePath = Storage::disk('custom_private')->path($path);

        if (!file_exists($filePath)) {
            abort(404);
        }

        return response()->file($filePath);
    }

    /**
     * Serve biodata files securely
     */
    public function showFile($path)
    {
        $filePath = Storage::disk('custom_private')->path($path);

        if (!file_exists($filePath)) {
            abort(404);
        }

        return response()->file($filePath);
    }
}
