@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-5">
    <div class="row align-items-center mb-4">
        <div class="col">
            <h1 class="display-5 fw-bold text-gradient" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                Welcome back, {{ Auth::user()->name }}! 👋
            </h1>
            <p class="text-muted fs-5">Here's what you can do today</p>
        </div>
    </div>

    <!-- Main Cards -->
    <div class="row g-4 mb-5">
        <!-- Train Tickets Card -->
        <div class="col-lg-6 col-md-12">
            <div class="card h-100 border-0 shadow-lg overflow-hidden">
                <div class="card-body p-0">
                    <div class="row g-0 h-100">
                        <div class="col-md-5 p-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                            <div style="font-size: 5rem; line-height: 1;">🚂</div>
                            <h4 class="mt-3 fw-bold">Train Tickets</h4>
                        </div>
                        <div class="col-md-7 p-4 d-flex flex-column justify-content-between">
                            <div>
                                <p class="text-muted mb-3">Book and manage train ticket reservations easily</p>
                                <ul class="list-unstyled small text-muted">
                                    <li><i class="fas fa-check text-success me-2"></i>View all bookings</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Create new tickets</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Edit & delete tickets</li>
                                </ul>
                            </div>
                            <a href="/train-tickets" class="btn btn-primary mt-3">
                                <i class="fas fa-arrow-right me-2"></i>Go to Trains
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Flight Tickets Card -->
        <div class="col-lg-6 col-md-12">
            <div class="card h-100 border-0 shadow-lg overflow-hidden">
                <div class="card-body p-0">
                    <div class="row g-0 h-100">
                        <div class="col-md-5 p-4" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                            <div style="font-size: 5rem; line-height: 1;">✈️</div>
                            <h4 class="mt-3 fw-bold">Flight Tickets</h4>
                        </div>
                        <div class="col-md-7 p-4 d-flex flex-column justify-content-between">
                            <div>
                                <p class="text-muted mb-3">Manage your flight reservations and bookings</p>
                                <ul class="list-unstyled small text-muted">
                                    <li><i class="fas fa-check text-success me-2"></i>View all bookings</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Create new tickets</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Edit & delete tickets</li>
                                </ul>
                            </div>
                            <a href="/flight-tickets" class="btn btn-danger mt-3" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border: none;">
                                <i class="fas fa-arrow-right me-2"></i>Go to Flights
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Cards -->
    <div class="row g-4">
        <!-- Account Info -->
        <div class="col-lg-6">
            <div class="card border-0 shadow">
                <div class="card-header py-3">
                    <h5 class="mb-0"><i class="fas fa-user-circle me-2"></i>Account Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <p class="text-muted mb-0 small">Name</p>
                        </div>
                        <div class="col-sm-8">
                            <p class="fw-bold mb-0">{{ Auth::user()->name }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <p class="text-muted mb-0 small">Email</p>
                        </div>
                        <div class="col-sm-8">
                            <p class="fw-bold mb-0">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Tips -->
        <div class="col-lg-6">
            <div class="card border-0 shadow">
                <div class="card-header py-3">
                    <h5 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Quick Tips</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-star text-warning me-2"></i><small>Create multiple bookings for different routes</small></li>
                        <li class="mb-2"><i class="fas fa-star text-warning me-2"></i><small>Edit your bookings anytime before travel</small></li>
                        <li><i class="fas fa-star text-warning me-2"></i><small>Delete bookings that you no longer need</small></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
