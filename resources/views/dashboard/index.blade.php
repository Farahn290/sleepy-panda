@extends('layouts.dashboard')

@section('title', 'Dashboard - Sleepy Panda')

@section('content')
<!-- Top Charts Row - Daily, Weekly, Monthly Reports -->
<div class="row g-3 mb-4">
    <div class="col-lg-4">
        <div class="chart-card">
            <div class="card-header">
                <h3 class="card-title">Daily Report</h3>
                <div class="chart-legend">
                    <div class="legend-item">
                        <span class="legend-dot" style="background: #ec4899;"></span>
                        <span>Female</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot" style="background: #3b82f6;"></span>
                        <span>Male</span>
                    </div>
                </div>
            </div>
            <div style="height: 180px;">
                <canvas id="dailyChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="chart-card">
            <div class="card-header">
                <h3 class="card-title">Weekly Report</h3>
                <div class="chart-legend">
                    <div class="legend-item">
                        <span class="legend-dot" style="background: #ec4899;"></span>
                        <span>Female</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot" style="background: #3b82f6;"></span>
                        <span>Male</span>
                    </div>
                </div>
            </div>
            <div style="height: 180px;">
                <canvas id="weeklyChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="chart-card">
            <div class="card-header">
                <h3 class="card-title">Monthly Report</h3>
                <div class="chart-legend">
                    <div class="legend-item">
                        <span class="legend-dot" style="background: #ec4899;"></span>
                        <span>Female</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot" style="background: #3b82f6;"></span>
                        <span>Male</span>
                    </div>
                </div>
            </div>
            <div style="height: 180px;">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards Row -->
<div class="row g-3 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="stat-label">Total Users</div>
            <div class="stat-content">
                <i class="bi bi-person stat-icon"></i>
                <span class="stat-value">4500</span>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="stat-label">Female Users</div>
            <div class="stat-content">
                <i class="bi bi-person stat-icon"></i>
                <span class="stat-value">2000</span>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="stat-label">Male Users</div>
            <div class="stat-content">
                <i class="bi bi-person stat-icon"></i>
                <span class="stat-value">2500</span>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="stat-label">Average Time</div>
            <div class="stat-content">
                <i class="bi bi-clock stat-icon"></i>
                <span class="stat-value">154.25</span>
            </div>
        </div>
    </div>
</div>

<!-- Average Users Sleep Time Chart -->
<div class="chart-card">
    <div class="card-header">
        <h3 class="card-title">Average Users Sleep Time</h3>
        <div class="chart-legend">
            <div class="legend-item">
                <span class="legend-dot" style="background: #ec4899;"></span>
                <span>Female</span>
            </div>
            <div class="legend-item">
                <span class="legend-dot" style="background: #3b82f6;"></span>
                <span>Male</span>
            </div>
        </div>
    </div>
    <div style="height: 250px;">
        <canvas id="sleepTimeChart"></canvas>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const chartColors = {
        female: '#ec4899',
        male: '#3b82f6',
        grid: 'rgba(55, 65, 81, 0.5)',
        text: '#9ca3af'
    };

    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            x: {
                grid: {
                    display: false
                },
                ticks: {
                    color: chartColors.text,
                    font: { size: 10 }
                }
            },
            y: {
                grid: {
                    color: chartColors.grid
                },
                ticks: {
                    color: chartColors.text,
                    font: { size: 10 }
                }
            }
        }
    };

    // Daily Report Chart
    new Chart(document.getElementById('dailyChart'), {
        type: 'bar',
        data: {
            labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            datasets: [
                {
                    data: [1800, 1500, 2000, 1200, 1800, 1600, 1400],
                    backgroundColor: chartColors.female,
                    borderRadius: 4,
                    barPercentage: 0.6
                },
                {
                    data: [1500, 1800, 1600, 1900, 1400, 1700, 1800],
                    backgroundColor: chartColors.male,
                    borderRadius: 4,
                    barPercentage: 0.6
                }
            ]
        },
        options: chartOptions
    });

    // Weekly Report Chart
    new Chart(document.getElementById('weeklyChart'), {
        type: 'bar',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            datasets: [
                {
                    data: [1200, 900, 1400, 1100],
                    backgroundColor: chartColors.female,
                    borderRadius: 4,
                    barPercentage: 0.6
                },
                {
                    data: [1000, 1100, 1200, 1300],
                    backgroundColor: chartColors.male,
                    borderRadius: 4,
                    barPercentage: 0.6
                }
            ]
        },
        options: chartOptions
    });

    // Monthly Report Chart
    new Chart(document.getElementById('monthlyChart'), {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt'],
            datasets: [
                {
                    data: [1500, 1200, 1800, 1400, 1600, 1300, 1700, 1500, 1400, 1600],
                    backgroundColor: chartColors.female,
                    borderRadius: 3,
                    barPercentage: 0.5
                },
                {
                    data: [1300, 1400, 1500, 1600, 1400, 1500, 1400, 1600, 1500, 1400],
                    backgroundColor: chartColors.male,
                    borderRadius: 3,
                    barPercentage: 0.5
                }
            ]
        },
        options: chartOptions
    });

    // Average Sleep Time Chart
    new Chart(document.getElementById('sleepTimeChart'), {
        type: 'line',
        data: {
            labels: ['Jan 01', 'Jan 02', 'Jan 03', 'Jan 04', 'Jan 05', 'Jan 06'],
            datasets: [
                {
                    label: 'Female',
                    data: [5, 6.5, 5.5, 7, 6, 5.5],
                    borderColor: chartColors.female,
                    backgroundColor: 'transparent',
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: chartColors.female
                },
                {
                    label: 'Male',
                    data: [4, 5, 6, 5.5, 6.5, 7],
                    borderColor: chartColors.male,
                    backgroundColor: 'transparent',
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: chartColors.male
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    grid: {
                        color: chartColors.grid
                    },
                    ticks: {
                        color: chartColors.text,
                        font: { size: 11 }
                    }
                },
                y: {
                    grid: {
                        color: chartColors.grid
                    },
                    ticks: {
                        color: chartColors.text,
                        font: { size: 11 },
                        callback: function(value) {
                            return value + 'h';
                        }
                    },
                    min: 0,
                    max: 10
                }
            }
        }
    });
</script>
@endpush
