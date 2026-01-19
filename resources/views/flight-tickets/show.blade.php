@extends('layouts.app')

@section('title', 'Flight Ticket Details')

@section('content')
<div class="page-header">
    <div class="container">
        <h1>✈️ Flight Ticket Details</h1>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-body p-4">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-muted">Date</h5>
                            <p class="fs-5"><span class="badge bg-info">{{ $ticket['tanggal'] }}</span></p>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-muted">Airline</h5>
                            <p class="fs-5"><strong>{{ $ticket['maskapai'] }}</strong></p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5 class="text-muted">Route</h5>
                            <p class="fs-5">{{ $ticket['rute_bandara'] }}</p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-muted">Class</h5>
                            <p class="fs-5">{{ $ticket['kelas'] }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-muted">Service</h5>
                            <p class="fs-5">{{ $ticket['layanan'] }}</p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-muted">Departure</h5>
                            <p class="fs-5"><strong>{{ $ticket['berangkat'] }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-muted">Arrival</h5>
                            <p class="fs-5"><strong>{{ $ticket['tiba'] }}</strong></p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5 class="text-muted">Duration</h5>
                            <p class="fs-5">{{ $ticket['durasi'] }}</p>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-muted">Normal Price</h5>
                            <p class="fs-4"><strong>Rp {{ number_format($ticket['harga_normal']) }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-muted">Promo Price</h5>
                            <p class="fs-4"><strong><span class="badge bg-warning">Rp {{ number_format($ticket['harga_promo']) }}</span></strong></p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5 class="text-muted">Available Seats</h5>
                            <p class="fs-4"><span class="badge bg-success">{{ $ticket['kursi_tersedia'] }} seats</span></p>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex gap-2">
                        <a href="/flight-tickets/{{ $ticket['id'] }}/edit" class="btn btn-warning btn-lg">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="/flight-tickets" class="btn btn-secondary btn-lg">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
