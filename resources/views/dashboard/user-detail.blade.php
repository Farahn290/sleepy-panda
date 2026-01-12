@extends('layouts.dashboard')

@section('title', 'User Detail - Sleepy Panda')
@section('page-title', 'User Detail')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="chart-card text-center">
            <div class="user-avatar mx-auto mb-3" style="width: 80px; height: 80px; font-size: 32px;">
                {{ strtoupper(substr($user->email, 0, 1)) }}
            </div>
            <h4>{{ $user->email }}</h4>
            <p class="text-muted">User ID: #{{ $user->id }}</p>
            
            @if($user->deleted_at)
                <span class="status-badge inactive">Deleted</span>
            @else
                <span class="status-badge active">Active</span>
            @endif
            
            <hr style="border-color: var(--border-color); margin: 20px 0;">
            
            <div class="text-start">
                <p class="mb-2">
                    <strong style="color: var(--text-secondary);">Created:</strong><br>
                    {{ $user->created_at->format('d M Y, H:i') }}
                </p>
                <p class="mb-2">
                    <strong style="color: var(--text-secondary);">Last Updated:</strong><br>
                    {{ $user->updated_at->format('d M Y, H:i') }}
                </p>
                @if($user->deleted_at)
                <p class="mb-2">
                    <strong style="color: var(--text-secondary);">Deleted At:</strong><br>
                    {{ $user->deleted_at->format('d M Y, H:i') }}
                </p>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="chart-card mb-4">
            <div class="card-header">
                <h3 class="card-title">Sleep Statistics</h3>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="text-center p-3" style="background: var(--secondary-dark); border-radius: 10px;">
                        <div style="font-size: 32px; color: var(--accent-teal); font-weight: 700;">7.5h</div>
                        <div style="color: var(--text-secondary); font-size: 14px;">Avg Sleep Time</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-3" style="background: var(--secondary-dark); border-radius: 10px;">
                        <div style="font-size: 32px; color: var(--accent-blue); font-weight: 700;">85%</div>
                        <div style="color: var(--text-secondary); font-size: 14px;">Sleep Quality</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-3" style="background: var(--secondary-dark); border-radius: 10px;">
                        <div style="font-size: 32px; color: var(--accent-purple); font-weight: 700;">28</div>
                        <div style="color: var(--text-secondary); font-size: 14px;">Total Sessions</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="chart-card">
            <div class="card-header">
                <h3 class="card-title">Sleep History (Last 7 Days)</h3>
            </div>
            <canvas id="userSleepChart" height="200"></canvas>
        </div>
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('users.index') }}" class="btn btn-outline">
        <i class="bi bi-arrow-left me-2"></i>Back to Users
    </a>
</div>
@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('userSleepChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                label: 'Sleep Hours',
                data: [7, 6.5, 8, 7.5, 6, 9, 8.5],
                backgroundColor: '#0fb9b1',
                borderRadius: 8
            }]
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
                        color: '#a0a0c0'
                    }
                },
                y: {
                    grid: {
                        color: 'rgba(42, 42, 90, 0.3)'
                    },
                    ticks: {
                        color: '#a0a0c0'
                    }
                }
            }
        }
    });
</script>
@endpush
