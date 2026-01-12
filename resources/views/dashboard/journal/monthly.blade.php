@extends('layouts.dashboard')

@section('title', 'Jurnal Tidur Monthly - Sleepy Panda')

@section('content')
<!-- Header with Dropdown -->
<div class="journal-header mb-4">
    <h2 class="journal-title">Jurnal Tidur Report</h2>
    <div class="dropdown">
        <button class="btn btn-period dropdown-toggle" type="button" data-bs-toggle="dropdown">
            <i class="bi bi-calendar3"></i> Monthly
        </button>
        <ul class="dropdown-menu dropdown-menu-dark">
            <li><a class="dropdown-item" href="{{ route('dashboard.journal.daily') }}">Daily</a></li>
            <li><a class="dropdown-item" href="{{ route('dashboard.journal.weekly') }}">Weekly</a></li>
            <li><a class="dropdown-item active" href="{{ route('dashboard.journal.monthly') }}">Monthly</a></li>
        </ul>
    </div>
</div>

<!-- Main Content Grid -->
<div class="row g-4">
    <!-- Left Column - Info Cards -->
    <div class="col-lg-4">
        <div class="info-card mb-3">
            <div class="info-header">
                <i class="bi bi-calendar-month"></i>
                <span>Bulan</span>
            </div>
            <div class="info-value">{{ now()->format('F Y') }}</div>
        </div>

        <div class="info-card mb-3">
            <div class="info-header">
                <i class="bi bi-people"></i>
                <span>Total User</span>
            </div>
            <div class="info-value">9,072 Users</div>
        </div>

        <div class="info-card mb-3">
            <div class="info-header">
                <i class="bi bi-clock"></i>
                <span>Average Durasi tidur</span>
            </div>
            <div class="info-value">7.3 Jam</div>
        </div>

        <div class="info-card mb-3">
            <div class="info-header">
                <i class="bi bi-moon"></i>
                <span>Average Waktu tidur</span>
            </div>
            <div class="info-value">22:45</div>
        </div>

        <div class="info-card">
            <div class="info-header">
                <i class="bi bi-sun"></i>
                <span>Average Waktu bangun</span>
            </div>
            <div class="info-value">06:05</div>
        </div>
    </div>

    <!-- Right Column - Chart -->
    <div class="col-lg-8">
        <div class="chart-card">
            <div class="card-header">
                <h3 class="card-title">Users per Minggu</h3>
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
            <div style="height: 300px;">
                <canvas id="monthlyUsersChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Monthly Comparison Section -->
<div class="row g-4 mt-2">
    <div class="col-lg-6">
        <div class="chart-card">
            <div class="card-header">
                <h3 class="card-title">Perbandingan Bulan</h3>
            </div>
            <div style="height: 250px;">
                <canvas id="monthComparisonChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="alert-section">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="bi bi-exclamation-triangle text-warning"></i>
                    Alert Insomnia Bulan Ini
                </h3>
            </div>
            <div class="alert-list">
                @foreach([
                    ['name' => 'Sarah Johnson', 'week' => 'Week 1', 'avg' => '3.2 jam', 'status' => 'Severe'],
                    ['name' => 'David Miller', 'week' => 'Week 2', 'avg' => '4.1 jam', 'status' => 'Moderate'],
                    ['name' => 'Emma Wilson', 'week' => 'Week 3', 'avg' => '4.3 jam', 'status' => 'Moderate'],
                    ['name' => 'Robert Taylor', 'week' => 'Week 4', 'avg' => '5.2 jam', 'status' => 'Mild'],
                    ['name' => 'Jennifer Lee', 'week' => 'Week 4', 'avg' => '5.5 jam', 'status' => 'Mild'],
                ] as $alert)
                <div class="alert-item">
                    <div class="alert-user">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($alert['name']) }}&background=14b8a6&color=fff&size=36" alt="{{ $alert['name'] }}">
                        <div class="alert-user-info">
                            <div class="alert-user-name">{{ $alert['name'] }}</div>
                            <div class="alert-user-time">{{ $alert['week'] }} • Avg Durasi: {{ $alert['avg'] }}</div>
                        </div>
                    </div>
                    <span class="alert-status {{ strtolower($alert['status']) }}">{{ $alert['status'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .journal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .journal-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
    }

    .btn-period {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        color: var(--text-primary);
        padding: 0.5rem 1rem;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-period:hover {
        background: var(--surface-hover);
        color: var(--text-primary);
    }

    .info-card {
        background: var(--card-bg);
        border-radius: 12px;
        padding: 1rem 1.25rem;
    }

    .info-header {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--text-secondary);
        font-size: 0.85rem;
        margin-bottom: 0.5rem;
    }

    .info-header i {
        color: var(--accent-teal);
    }

    .info-value {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text-primary);
    }

    .section-header {
        margin-bottom: 1rem;
    }

    .section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin: 0;
    }

    .alert-section {
        background: var(--card-bg);
        border-radius: 12px;
        padding: 1.25rem;
        height: 100%;
    }

    .alert-list {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .alert-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem;
        background: rgba(255, 255, 255, 0.03);
        border-radius: 8px;
    }

    .alert-user {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .alert-user img {
        width: 36px;
        height: 36px;
        border-radius: 50%;
    }

    .alert-user-name {
        font-weight: 500;
        color: var(--text-primary);
    }

    .alert-user-time {
        font-size: 0.8rem;
        color: var(--text-secondary);
    }

    .alert-status {
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .alert-status.severe {
        background: rgba(239, 68, 68, 0.2);
        color: #ef4444;
    }

    .alert-status.moderate {
        background: rgba(245, 158, 11, 0.2);
        color: #f59e0b;
    }

    .alert-status.mild {
        background: rgba(34, 197, 94, 0.2);
        color: #22c55e;
    }
</style>
@endpush

@push('scripts')
<script>
    const chartColors = {
        female: '#ec4899',
        male: '#3b82f6',
        grid: 'rgba(55, 65, 81, 0.5)',
        text: '#9ca3af'
    };

    // Weekly Users Chart
    new Chart(document.getElementById('monthlyUsersChart'), {
        type: 'bar',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            datasets: [
                {
                    label: 'Female',
                    data: [1200, 1100, 1350, 1250],
                    backgroundColor: chartColors.female,
                    borderRadius: 4,
                    barPercentage: 0.6
                },
                {
                    label: 'Male',
                    data: [1150, 1200, 1280, 1190],
                    backgroundColor: chartColors.male,
                    borderRadius: 4,
                    barPercentage: 0.6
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
                        display: false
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
                        font: { size: 11 }
                    }
                }
            }
        }
    });

    // Month Comparison Chart
    new Chart(document.getElementById('monthComparisonChart'), {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [
                {
                    label: 'Female',
                    data: [7.2, 7.0, 7.5, 7.3, 7.1, 7.4],
                    borderColor: chartColors.female,
                    backgroundColor: 'transparent',
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: chartColors.female
                },
                {
                    label: 'Male',
                    data: [6.8, 7.1, 6.9, 7.2, 7.0, 7.3],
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
                    min: 5,
                    max: 10
                }
            }
        }
    });
</script>
@endpush
