<?php

namespace App\Http\Controllers;

use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Str;
use function Laravel\Prompts\select;
use function Laravel\Prompts\table;

class ImageGalleryController extends Controller
{
    public function imageGallery(Request $request)
    {
        // Handle upload
        if ($request->isMethod('post')) {
            $request->validate(
                [
                    'image_title' => 'required|string',
                    'image_title_hi' => 'required|string',
                    'image_file' => 'required|mimes:jpg,jpeg,png,gif|max:2048',
                ],
                [
                    'image_title.required' => 'Please enter an image title (english).',
                    'image_title_hi.required' => 'Please enter an image title (hindi).',
                    'image_file.required' => 'Please select an image to upload.',
                    'image_file.mimes' => 'Only JPG, JPEG, PNG, and GIF formats are allowed.',
                    'image_file.max' => 'The image size must not exceed 2 MB.',
                    'image_file.uploaded' => 'The uploaded file is too large or invalid. Please upload an image under 2 MB.',
                ]
            );

            $file = $request->file('image_file');
            $originalName = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $fileName = time() . '_' . Str::random(8) . '.' . $extension;

            // Ensure "gallery" folder exists in custom_private disk
            if (!Storage::disk('custom_private')->exists('gallery')) {
                Storage::disk('custom_private')->makeDirectory('gallery');
            }

            // Store inside gallery folder
            Storage::disk('custom_private')->putFileAs('gallery', $file, $fileName);

            // Save metadata into DB
            DB::table('tbl_image_gallery')->insert([
                'image_title' => $request->image_title,
                'image_title_hi' => $request->image_title,
                'original_file_name' => $originalName,
                'uploaded_file_name' => $fileName,
                'file_type' => $extension,
                'file_url' => 'gallery/' . $fileName, // relative path
                'file_size' => $file->getSize(),
                'is_active' => 1,
                'created_by' => session('user_id'),
                'created_ip' => $request->ip(),
                'created_at' => now(),
            ]);


            return redirect()->back()->with('success', 'Image uploaded successfully!');
        }

        // Fetch gallery images
        $images = DB::table('tbl_image_gallery')
            ->where('is_active', 1)
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.image-gallery.add-gallery', compact('images'));
    }

    /**
     * Serve stored images securely from custom_private disk
     */
    public function showImage($path)
    {
        $filePath = Storage::disk('custom_private')->path($path);

        if (!file_exists($filePath)) {
            abort(404);
        }

        return response()->file($filePath);
    }

    public function imageGalleryList()
    {
        // Fetch gallery images
        $images = DB::table('tbl_image_gallery')
            ->where('is_active', 1)
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.image-gallery.image-gallery-list', compact('images'));
    }
    public function edit($id)
    {
        $image = DB::table('tbl_image_gallery')->find($id);

        if (!$image) {
            return redirect()->route('gallery.list')->with('error', 'Image not found.');
        }
          $mode = request()->query('mode', 'edit'); // default is edit

        return view('admin.image-gallery.edit-gallery', compact('image','mode'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'image_title' => 'required|string|max:255',
            'image_file' => 'nullable|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $image = DB::table('tbl_image_gallery')->find($id);

        if (!$image) {
            return redirect()->route('gallery.list')->with('error', 'Image not found.');
        }

        $updateData = [
            'image_title' => $request->image_title,
            'updated_by' => session('user_id'),
            'updated_ip' => $request->ip(),
            'updated_at' => now(),
        ];

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $extension = $file->getClientOriginalExtension();
            $fileName = time() . '_' . Str::random(8) . '.' . $extension;

            // delete old file if exists
            if ($image->uploaded_file_name && Storage::disk('custom_private')->exists('gallery/' . $image->uploaded_file_name)) {
                Storage::disk('custom_private')->delete('gallery/' . $image->uploaded_file_name);
            }

            // upload new file
            Storage::disk('custom_private')->putFileAs('gallery', $file, $fileName);

            $updateData['uploaded_file_name'] = $fileName;
            $updateData['original_file_name'] = $file->getClientOriginalName();
            $updateData['file_type'] = $extension;
            $updateData['file_url'] = 'gallery/' . $fileName;
            $updateData['file_size'] = $file->getSize();
        }

        DB::table('tbl_image_gallery')->where('id', $id)->update($updateData);

        return redirect()->route('gallery.list')->with('success', 'Image updated successfully!');
    }

    public function destroy($id)
    {
        $image = DB::table('tbl_image_gallery')->find($id);

        if (!$image) {
            return redirect()->route('gallery.list')->with('error', 'Image not found.');
        }

        // delete file from storage
        if ($image->uploaded_file_name && Storage::disk('custom_private')->exists('gallery/' . $image->uploaded_file_name)) {
            Storage::disk('custom_private')->delete('gallery/' . $image->uploaded_file_name);
        }

        DB::table('tbl_image_gallery')->where('id', $id)->delete();

        return redirect()->route('gallery.list')->with('success', 'Image deleted successfully!');
    }


    public function rtiOfficerDetails(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate(
                [
                    'rti_type' => 'required|in:RD,RO',
                    'title' => 'required|string',
                    'title_hi' => 'required|string',
                    'pdf_file' => 'required|mimes:pdf|max:5120', // 5 MB limit
                ],
                [
                    'rti_type.required' => 'Please select RTI/Officer type.',
                    'title.required' => 'Please enter a title in english.',
                    'title_hi.required' => 'Please enter a title in hindi.',
                    'pdf_file.required' => 'Please select a PDF file to upload.',
                    'pdf_file.mimes' => 'Only PDF format is allowed.',
                    'pdf_file.max' => 'The PDF size must not exceed 5 MB.',
                ]
            );

            $ifExist = DB::table('tbl_rti_details')
                ->where('rti_type', $request->rti_type)
                ->exists();

            if ($ifExist) {
                return redirect()->back()->with('error', 'File Already Uploaded, You can edit previous File!');
            }
            $file = $request->file('pdf_file');
            $originalName = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $fileName = time() . '_' . Str::random(8) . '.' . $extension;

            // Ensure "rti" folder exists in custom_private disk
            if (!Storage::disk('custom_private')->exists('rti')) {
                Storage::disk('custom_private')->makeDirectory('rti');
            }

            // Store inside rti folder
            Storage::disk('custom_private')->putFileAs('rti', $file, $fileName);

            // Save metadata into tbl_rti_details
            DB::table(table: 'tbl_rti_details')->insert([
                'rti_type' => $request->rti_type,
                'title' => $request->title,
                'title_hi' => $request->title_hi,
                'original_file_name' => $originalName,
                'uploaded_file_name' => $fileName,
                'file_type' => $extension,
                'file_url' => 'rti/' . $fileName, // relative path
                'file_size' => $file->getSize(),
                'is_active' => 1,
                'created_by' => session('user_id'),
                'created_ip' => $request->ip(),
                'created_at' => now(),
            ]);

            return redirect()->back()->with('success', 'PDF uploaded successfully!');
        }

        // Fetch uploaded RTI details
        $files = DB::table('tbl_rti_details')
            ->where('is_active', 1)
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.rti.add-rti-details', compact('files'));
    }

    public function rtiDetailList()
    {
        // Fetch gallery images
        $images = DB::table('tbl_rti_details')
            ->where('is_active', 1)
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.rti.rti-detail-list', compact('images'));
    }


}
