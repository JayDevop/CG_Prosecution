<?php

namespace App\Http\Controllers;

use App\Models\DirectorsMessage;
use Illuminate\Http\Request;

class DirectorsMessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $directorMessage = DirectorsMessage::first();
        return view('admin.director-message.index', compact('directorMessage'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'heading_english' => 'required|string|max:400',
            'heading_hindi' => 'nullable|string|max:400',
            'message_english' => 'required|string',
            'message_hindi' => 'nullable|string',
        ]);

        try {
            $directorMessage = DirectorsMessage::first();

            if ($directorMessage) {
                $directorMessage->update([
                    'heading_english' => $request->heading_english,
                    'heading_hindi' => $request->heading_hindi,
                    'message_english' => $request->message_english,
                    'message_hindi' => $request->message_hindi,
                    'updated_by' => session('user_id'),
                    'updated_ip' => $request->ip(),
                ]);
            } else {
                DirectorsMessage::create([
                    'heading_english' => $request->heading_english,
                    'heading_hindi' => $request->heading_hindi,
                    'message_english' => $request->message_english,
                    'message_hindi' => $request->message_hindi,
                    'created_by' => session('user_id'),
                    'created_ip' => $request->ip(),
                ]);
            }

            session()->flash('status', 'success');
            session()->flash('statusMsg', 'Director Generals message updated successfully!');
            return redirect()->route('admin.directorMessageList');

        } catch (\Exception $e) {
            session()->flash('status', 'danger');
            session()->flash('statusMsg', 'Failed to update message: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }
}
