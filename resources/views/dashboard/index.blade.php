@extends('layouts.app')

@section('title', 'Dashboard - Eco Footprint Tracker')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h1 class="display-6 fw-bold mb-4">
                <i class="bi bi-speedometer2 text-success"></i> Dashboard
            </h1>
            <p class="text-muted">Welcome back, {{ Auth::user()->name }}! Here's your environmental impact overview.</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1">Total CO2</h6>
                            <h2 class="fw-bold mb-0">
                                {{ $userStats->total_co2_generated ?? 0 }} <small class="fs-6">kg</small>
                            </h2>
                        </div>
                        <i class="bi bi-cloud" style="font-size: 48px; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-primary text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1">This Week</h6>
                            <h2 class="fw-bold mb-0">
                                {{ round($weeklyFootprint ?? 0, 2) }} <small class="fs-6">kg</small>
                            </h2>
                        </div>
                        <i class="bi bi-calendar-week" style="font-size: 48px; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-warning text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1">This Month</h6>
                            <h2 class="fw-bold mb-0">
                                {{ round($monthlyFootprint ?? 0, 2) }} <small class="fs-6">kg</small>
                            </h2>
                        </div>
                        <i class="bi bi-calendar-month" style="font-size: 48px; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-info text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-1">Achievements</h6>
                            <h2 class="fw-bold mb-0">{{ $achievementsCount ?? 0 }}</h2>
                        </div>
                        <i class="bi bi-award" style="font-size: 48px; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart and Activities -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-graph-up"></i> Your Carbon Footprint (Last 7 Days)</h5>
                </div>
                <div class="card-body">
                    <canvas id="footprintChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-journal-text"></i> Today's Activities</h5>
                </div>
                <div class="card-body">
                    @if($todayActivities && count($todayActivities) > 0)
                        <div class="list-group list-group-flush">
                            @foreach($todayActivities as $activity)
                                <div class="list-group-item border-0 px-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="badge bg-success">{{ ucfirst($activity->activity_type) }}</span>
                                            <p class="mb-0 small mt-1">{{ $activity->description ?? 'N/A' }}</p>
                                        </div>
                                        <span class="text-danger fw-bold">{{ $activity->co2_generated }} kg</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-journal-x text-muted" style="font-size: 48px;"></i>
                            <p class="text-muted mt-3">No activities logged today</p>
                            <a href="{{ route('activities.create') }}" class="btn btn-success btn-sm">
                                <i class="bi bi-plus-circle"></i> Add Activity
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="mb-3"><i class="bi bi-lightning"></i> Quick Actions</h5>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="{{ route('activities.create') }}" class="btn btn-outline-success w-100">
                                <i class="bi bi-plus-circle"></i> Add Activity
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('leaderboard') }}" class="btn btn-outline-warning w-100">
                                <i class="bi bi-trophy"></i> View Leaderboard
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('suggestions') }}" class="btn btn-outline-info w-100">
                                <i class="bi bi-lightbulb"></i> Get Suggestions
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('achievements') }}" class="btn btn-outline-danger w-100">
                                <i class="bi bi-award"></i> View Achievements
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Chart.js for Footprint Over Time
    const ctx = document.getElementById('footprintChart').getContext('2d');
    const chartData = @json($last7Days);
    
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.map(d => d.date),
            datasets: [{
                label: 'CO2 Generated (kg)',
                data: chartData.map(d => d.footprint),
                borderColor: 'rgb(25, 135, 84)',
                backgroundColor: 'rgba(25, 135, 84, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endpush