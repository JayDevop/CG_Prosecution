<?php

namespace App\Http\Controllers;

use App\Models\YoutubeVideoGallery;
use Illuminate\Http\Request;

class YoutubeVideoGalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $videos = YoutubeVideoGallery::orderBy('created_at', 'desc')->get();
        return view('admin.video-gallery.index', compact('videos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.video-gallery.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'video_name' => 'required|string|max:255',
            'video_link' => 'required|url|max:500',
            'status' => 'boolean',
        ]);

        try {
            YoutubeVideoGallery::create([
                'video_name' => $request->video_name,
                'video_link' => $request->video_link,
                'status' => $request->has('status') ? 1 : 0,
                'created_by' => session('user_id'),
                'created_ip' => $request->ip(),
            ]);

            session()->flash('status', 'success');
            session()->flash('statusMsg', 'Video added successfully!');
            return redirect()->route('admin.videoGalleryList');

        } catch (\Exception $e) {
            session()->flash('status', 'danger');
            session()->flash('statusMsg', 'Failed to add video: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(YoutubeVideoGallery $youtubeVideoGallery)
    {
        return view('admin.video-gallery.show', compact('youtubeVideoGallery'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(YoutubeVideoGallery $youtubeVideoGallery)
    {
        return view('admin.video-gallery.edit', compact('youtubeVideoGallery'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, YoutubeVideoGallery $youtubeVideoGallery)
    {
        $request->validate([
            'video_name' => 'required|string|max:255',
            'video_link' => 'required|url|max:500',
            'status' => 'boolean',
        ]);

        try {
            $youtubeVideoGallery->update([
                'video_name' => $request->video_name,
                'video_link' => $request->video_link,
                'status' => $request->has('status') ? 1 : 0,
                'updated_by' => session('user_id'),
                'updated_ip' => $request->ip(),
            ]);

            session()->flash('status', 'success');
            session()->flash('statusMsg', 'Video updated successfully!');
            return redirect()->route('admin.videoGalleryList');

        } catch (\Exception $e) {
            session()->flash('status', 'danger');
            session()->flash('statusMsg', 'Failed to update video: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(YoutubeVideoGallery $youtubeVideoGallery)
    {
        try {
            $youtubeVideoGallery->delete();

            session()->flash('status', 'success');
            session()->flash('statusMsg', 'Video deleted successfully!');
            return redirect()->route('admin.videoGalleryList');

        } catch (\Exception $e) {
            session()->flash('status', 'danger');
            session()->flash('statusMsg', 'Failed to delete video: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Toggle video status
     */
    public function toggleStatus(YoutubeVideoGallery $youtubeVideoGallery)
    {
        try {
            $youtubeVideoGallery->update([
                'status' => !$youtubeVideoGallery->status,
                'updated_by' => session('user_id'),
                'updated_ip' => request()->ip(),
            ]);

            $status = $youtubeVideoGallery->status ? 'activated' : 'deactivated';
            session()->flash('status', 'success');
            session()->flash('statusMsg', "Video {$status} successfully!");
            return redirect()->route('admin.videoGalleryList');

        } catch (\Exception $e) {
            session()->flash('status', 'danger');
            session()->flash('statusMsg', 'Failed to update video status: ' . $e->getMessage());
            return redirect()->back();
        }
    }
}
