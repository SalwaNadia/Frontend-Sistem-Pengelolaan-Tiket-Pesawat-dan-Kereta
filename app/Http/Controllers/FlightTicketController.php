<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FlightTicketController extends Controller
{
    protected $apiUrl = 'http://localhost:8000';

    public function index()
    {
        try {
            $response = Http::get($this->apiUrl . '/api/flight-tickets');
            $tickets = $response->json()['data'] ?? [];
        } catch (\Exception $e) {
            $tickets = [];
            session()->flash('error', 'Failed to fetch tickets: ' . $e->getMessage());
        }

        return view('flight-tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('flight-tickets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'rute_bandara' => 'required|string',
            'maskapai' => 'required|string',
            'kelas' => 'required|string',
            'berangkat' => 'required',
            'tiba' => 'required',
            'durasi' => 'required|string',
            'layanan' => 'required|string',
            'harga_normal' => 'required|integer',
            'harga_promo' => 'required|integer',
            'kursi_tersedia' => 'required|integer',
        ]);

        try {
            $response = Http::post($this->apiUrl . '/api/flight-tickets', $validated);
            
            if ($response->successful()) {
                return redirect('/flight-tickets')->with('success', 'Flight ticket created successfully!');
            } else {
                return back()->with('error', 'Failed to create ticket')->withInput();
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        try {
            $response = Http::get($this->apiUrl . '/api/flight-tickets/' . $id);
            
            if ($response->successful()) {
                $ticket = $response->json()['data'];
                return view('flight-tickets.show', compact('ticket'));
            } else {
                return redirect('/flight-tickets')->with('error', 'Ticket not found');
            }
        } catch (\Exception $e) {
            return redirect('/flight-tickets')->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $response = Http::get($this->apiUrl . '/api/flight-tickets/' . $id);
            
            if ($response->successful()) {
                $ticket = $response->json()['data'];
                return view('flight-tickets.edit', compact('ticket'));
            } else {
                return redirect('/flight-tickets')->with('error', 'Ticket not found');
            }
        } catch (\Exception $e) {
            return redirect('/flight-tickets')->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'rute_bandara' => 'required|string',
            'maskapai' => 'required|string',
            'kelas' => 'required|string',
            'berangkat' => 'required',
            'tiba' => 'required',
            'durasi' => 'required|string',
            'layanan' => 'required|string',
            'harga_normal' => 'required|integer',
            'harga_promo' => 'required|integer',
            'kursi_tersedia' => 'required|integer',
        ]);

        try {
            $response = Http::put($this->apiUrl . '/api/flight-tickets/' . $id, $validated);
            
            if ($response->successful()) {
                return redirect('/flight-tickets')->with('success', 'Flight ticket updated successfully!');
            } else {
                return back()->with('error', 'Failed to update ticket')->withInput();
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $response = Http::delete($this->apiUrl . '/api/flight-tickets/' . $id);
            
            if ($response->successful()) {
                return redirect('/flight-tickets')->with('success', 'Flight ticket deleted successfully!');
            } else {
                return back()->with('error', 'Failed to delete ticket');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
