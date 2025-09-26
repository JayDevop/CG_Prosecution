<?php

namespace App\Http\Controllers;

use App\Models\Introduction;
use Illuminate\Http\Request;

class IntroductionController extends Controller
{
    /**
     * Display the about us management page.
     */
    public function index()
    {
        $introduction = Introduction::first();
        return view('admin.about.index', compact('introduction'));
    }

    /**
     * Store or update the about us content.
     */
    public function store(Request $request)
    {
        $request->validate([
            'heading_english' => 'nullable|string|max:200',
            'heading_hindi' => 'nullable|string|max:200',
            'introduction_english' => 'nullable|string|max:5000',
            'introduction_hindi' => 'nullable|string|max:10000',
        ]);

        try {
            // Use rich text content from Summernote editors
            $introduction_english = $request->introduction_english;
            $introduction_hindi = $request->introduction_hindi;

            $data = [
                'heading_english' => $request->heading_english,
                'heading_hindi' => $request->heading_hindi,
                'introduction_english' => $introduction_english,
                'introduction_hindi' => $introduction_hindi,
                'updated_by' => session('user_id'),
                'updated_ip' => $request->ip(),
            ];

            $introduction = Introduction::first();

            if ($introduction) {
                // Update existing record
                $introduction->update($data);
                session()->flash('status', 'success');
                session()->flash('statusMsg', 'About Us content updated successfully!');
            } else {
                // Create new record
                $data['created_by'] = session('user_id');
                $data['created_ip'] = $request->ip();
                Introduction::create($data);
                session()->flash('status', 'success');
                session()->flash('statusMsg', 'About Us content created successfully!');
            }

            return redirect()->route('admin.aboutUs');

        } catch (\Exception $e) {
            session()->flash('status', 'danger');
            session()->flash('statusMsg', 'Failed to save About Us content: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }
}
