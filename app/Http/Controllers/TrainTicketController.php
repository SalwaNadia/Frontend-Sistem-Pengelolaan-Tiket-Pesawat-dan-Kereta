<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TrainTicketController extends Controller
{
    protected $apiUrl = 'http://localhost:8000';

    public function index()
    {
        try {
            $response = Http::get($this->apiUrl . '/api/train-tickets');
            $tickets = $response->json()['data'] ?? [];
        } catch (\Exception $e) {
            $tickets = [];
            session()->flash('error', 'Failed to fetch tickets: ' . $e->getMessage());
        }

        return view('train-tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('train-tickets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'rute_stasiun' => 'required|string',
            'kereta' => 'required|string',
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
            $response = Http::post($this->apiUrl . '/api/train-tickets', $validated);
            
            if ($response->successful()) {
                return redirect('/train-tickets')->with('success', 'Train ticket created successfully!');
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
            $response = Http::get($this->apiUrl . '/api/train-tickets/' . $id);
            
            if ($response->successful()) {
                $ticket = $response->json()['data'];
                return view('train-tickets.show', compact('ticket'));
            } else {
                return redirect('/train-tickets')->with('error', 'Ticket not found');
            }
        } catch (\Exception $e) {
            return redirect('/train-tickets')->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $response = Http::get($this->apiUrl . '/api/train-tickets/' . $id);
            
            if ($response->successful()) {
                $ticket = $response->json()['data'];
                return view('train-tickets.edit', compact('ticket'));
            } else {
                return redirect('/train-tickets')->with('error', 'Ticket not found');
            }
        } catch (\Exception $e) {
            return redirect('/train-tickets')->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'rute_stasiun' => 'required|string',
            'kereta' => 'required|string',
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
            $response = Http::put($this->apiUrl . '/api/train-tickets/' . $id, $validated);
            
            if ($response->successful()) {
                return redirect('/train-tickets')->with('success', 'Train ticket updated successfully!');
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
            $response = Http::delete($this->apiUrl . '/api/train-tickets/' . $id);
            
            if ($response->successful()) {
                return redirect('/train-tickets')->with('success', 'Train ticket deleted successfully!');
            } else {
                return back()->with('error', 'Failed to delete ticket');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
