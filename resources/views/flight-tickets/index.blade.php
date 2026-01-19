@extends('layouts.app')

@section('title', 'Flight Tickets')

@section('content')
<div class="mb-5">
    <div class="row align-items-center mb-4">
        <div class="col">
            <h1 class="display-5 fw-bold" style="color: #f5576c;">
                <i class="fas fa-plane me-3"></i>Flight Tickets
            </h1>
            <p class="text-muted">Manage all your flight ticket reservations</p>
        </div>
        <div class="col-auto">
            <a href="/flight-tickets/create" class="btn btn-lg fw-bold rounded-3" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border: none; color: white;">
                <i class="fas fa-plus-circle me-2"></i> Add New Ticket
            </a>
        </div>
    </div>

    @if(empty($tickets))
        <div class="card border-0 shadow-lg rounded-4 p-5 text-center">
            <div style="font-size: 4rem; color: #f5576c; margin-bottom: 1rem;">
                <i class="fas fa-inbox"></i>
            </div>
            <h4 class="fw-bold">No Flight Tickets Yet</h4>
            <p class="text-muted mb-4">You haven't created any flight tickets yet. Click the button below to get started!</p>
            <a href="/flight-tickets/create" class="btn btn-danger">
                <i class="fas fa-plus me-2"></i> Create First Ticket
            </a>
        </div>
    @else
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                            <th class="text-white">
                                <i class="fas fa-calendar me-2"></i>Date
                            </th>
                            <th class="text-white">
                                <i class="fas fa-map-marker-alt me-2"></i>Route
                            </th>
                            <th class="text-white">
                                <i class="fas fa-plane me-2"></i>Airline
                            </th>
                            <th class="text-white">Class</th>
                            <th class="text-white">
                                <i class="fas fa-clock me-2"></i>Departure
                            </th>
                            <th class="text-white">
                                <i class="fas fa-clock me-2"></i>Arrival
                            </th>
                            <th class="text-white">
                                <i class="fas fa-tag me-2"></i>Price
                            </th>
                            <th class="text-white">Promo</th>
                            <th class="text-white">
                                <i class="fas fa-chair me-2"></i>Seats
                            </th>
                            <th class="text-white text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tickets as $ticket)
                            <tr class="align-middle">
                                <td>
                                    <span class="badge bg-gradient rounded-pill" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important;">
                                        {{ $ticket['tanggal'] }}
                                    </span>
                                </td>
                                <td>
                                    <strong>{{ Str::limit($ticket['rute_bandara'], 20) }}</strong>
                                </td>
                                <td>
                                    <span class="fw-bold" style="color: #f5576c;">{{ $ticket['maskapai'] }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark">{{ $ticket['kelas'] }}</span>
                                </td>
                                <td>{{ $ticket['berangkat'] }}</td>
                                <td>{{ $ticket['tiba'] }}</td>
                                <td>
                                    <strong>Rp {{ number_format($ticket['harga_normal']) }}</strong>
                                </td>
                                <td>
                                    <span class="badge" style="background: linear-gradient(135deg, #ffa502 0%, #ffb84d 100%);">
                                        Rp {{ number_format($ticket['harga_promo']) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                                        {{ $ticket['kursi_tersedia'] }} seats
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons justify-content-center">
                                        <a href="/flight-tickets/{{ $ticket['id'] }}" class="btn btn-sm btn-info rounded-2">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="/flight-tickets/{{ $ticket['id'] }}/edit" class="btn btn-sm rounded-2" style="background: linear-gradient(135deg, #ffa502 0%, #ffb84d 100%); border: none; color: white;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="/flight-tickets/{{ $ticket['id'] }}" 
                                              style="display:inline;" 
                                              onsubmit="return confirm('Are you sure you want to delete this ticket?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger rounded-2">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
