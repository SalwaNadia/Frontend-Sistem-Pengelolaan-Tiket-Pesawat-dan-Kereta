@extends('layouts.app')

@section('title', 'Create Flight Ticket')

@section('content')
<div class="page-header">
    <div class="container">
        <h1>✈️ Add New Flight Ticket</h1>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="/flight-tickets">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tanggal" class="form-label">Date</label>
                                <input type="date" class="form-control @error('tanggal') is-invalid @enderror" 
                                       id="tanggal" name="tanggal" value="{{ old('tanggal') }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="rute_bandara" class="form-label">Route (Airport)</label>
                                <input type="text" class="form-control @error('rute_bandara') is-invalid @enderror" 
                                       id="rute_bandara" name="rute_bandara" value="{{ old('rute_bandara') }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="maskapai" class="form-label">Airline</label>
                                <input type="text" class="form-control @error('maskapai') is-invalid @enderror" 
                                       id="maskapai" name="maskapai" value="{{ old('maskapai') }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="kelas" class="form-label">Class</label>
                                <select class="form-control @error('kelas') is-invalid @enderror" 
                                        id="kelas" name="kelas" required>
                                    <option value="">Select Class</option>
                                    <option value="Ekonomi" {{ old('kelas') == 'Ekonomi' ? 'selected' : '' }}>Ekonomi</option>
                                    <option value="Business" {{ old('kelas') == 'Business' ? 'selected' : '' }}>Business</option>
                                    <option value="First" {{ old('kelas') == 'First' ? 'selected' : '' }}>First</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="berangkat" class="form-label">Departure Time</label>
                                <input type="time" class="form-control @error('berangkat') is-invalid @enderror" 
                                       id="berangkat" name="berangkat" value="{{ old('berangkat') }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="tiba" class="form-label">Arrival Time</label>
                                <input type="time" class="form-control @error('tiba') is-invalid @enderror" 
                                       id="tiba" name="tiba" value="{{ old('tiba') }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="durasi" class="form-label">Duration</label>
                                <input type="text" class="form-control @error('durasi') is-invalid @enderror" 
                                       id="durasi" name="durasi" value="{{ old('durasi') }}" placeholder="e.g. 2j 55m" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="layanan" class="form-label">Service</label>
                                <input type="text" class="form-control @error('layanan') is-invalid @enderror" 
                                       id="layanan" name="layanan" value="{{ old('layanan') }}" placeholder="e.g. Bagasi 20kg, Snack" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="harga_normal" class="form-label">Normal Price (Rp)</label>
                                <input type="number" class="form-control @error('harga_normal') is-invalid @enderror" 
                                       id="harga_normal" name="harga_normal" value="{{ old('harga_normal') }}" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="harga_promo" class="form-label">Promo Price (Rp)</label>
                                <input type="number" class="form-control @error('harga_promo') is-invalid @enderror" 
                                       id="harga_promo" name="harga_promo" value="{{ old('harga_promo') }}" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="kursi_tersedia" class="form-label">Available Seats</label>
                                <input type="number" class="form-control @error('kursi_tersedia') is-invalid @enderror" 
                                       id="kursi_tersedia" name="kursi_tersedia" value="{{ old('kursi_tersedia') }}" required>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-lg flex-grow-1">
                                <i class="fas fa-save"></i> Create Ticket
                            </button>
                            <a href="/flight-tickets" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
