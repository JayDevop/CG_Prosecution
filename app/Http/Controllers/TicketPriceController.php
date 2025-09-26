<?php

namespace App\Http\Controllers;

use App\Models\TicketPrice;
use Illuminate\Http\Request;

class TicketPriceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Get the first ticket price record or create a new one
        $ticketPrice = TicketPrice::first();
        return view('admin.ticket-price.index', compact('ticketPrice'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
            'description_hindi' => 'nullable|string',
        ]);

        try {
            // Check if ticket price already exists
            $ticketPrice = TicketPrice::first();
            
            if ($ticketPrice) {
                // Update existing record
                $ticketPrice->update([
                    'description' => $request->description,
                    'description_hindi' => $request->description_hindi,
                    'updated_by' => session('user_id'),
                    'updated_ip' => $request->ip(),
                ]);
            } else {
                // Create new record
                TicketPrice::create([
                    'description' => $request->description,
                    'description_hindi' => $request->description_hindi,
                    'created_by' => session('user_id'),
                    'created_ip' => $request->ip(),
                ]);
            }

            session()->flash('status', 'success');
            session()->flash('statusMsg', 'Ticket price updated successfully!');
            return redirect()->route('admin.ticketPriceList');

        } catch (\Exception $e) {
            session()->flash('status', 'danger');
            session()->flash('statusMsg', 'Failed to update ticket price: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

}
