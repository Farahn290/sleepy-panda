@extends('layouts.dashboard')

@section('title', 'Database User - Sleepy Panda')

@section('content')
<!-- Stats Cards Row -->
<div class="row g-3 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon-wrapper blue">
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">{{ $stats['total'] ?? 4500 }}</div>
                <div class="stat-label">Total Users</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon-wrapper green">
                <i class="bi bi-person-check-fill"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">{{ $stats['active'] ?? 3200 }}</div>
                <div class="stat-label">Active Users</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon-wrapper teal">
                <i class="bi bi-person-plus-fill"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">{{ $stats['new'] ?? 156 }}</div>
                <div class="stat-label">New Users</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon-wrapper red">
                <i class="bi bi-person-x-fill"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">{{ $stats['inactive'] ?? 144 }}</div>
                <div class="stat-label">Inactive Users</div>
            </div>
        </div>
    </div>
</div>

<!-- Filter and Search Bar -->
<div class="filter-bar mb-4">
    <div class="search-box">
        <i class="bi bi-search"></i>
        <input type="text" class="form-control" placeholder="Search users..." id="searchInput">
    </div>
    <div class="filter-actions">
        <div class="dropdown">
            <button class="btn btn-filter dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-sort-down"></i> Sort by
            </button>
            <ul class="dropdown-menu dropdown-menu-dark">
                <li><a class="dropdown-item" href="#">Name A-Z</a></li>
                <li><a class="dropdown-item" href="#">Name Z-A</a></li>
                <li><a class="dropdown-item" href="#">Last Active</a></li>
                <li><a class="dropdown-item" href="#">Status</a></li>
            </ul>
        </div>
        <button class="btn btn-filter" onclick="location.reload()">
            <i class="bi bi-arrow-clockwise"></i> Refresh
        </button>
    </div>
</div>

<!-- Users Table -->
<div class="table-card">
    <div class="table-responsive">
        <table class="table user-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Contact</th>
                    <th>Sleep Status</th>
                    <th>Status</th>
                    <th>Last Active</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($users ?? [] as $user)
                <tr>
                    <td>
                        <div class="user-cell">
                            <div class="user-avatar">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=14b8a6&color=fff&size=40" alt="{{ $user->name }}">
                            </div>
                            <div class="user-info">
                                <div class="user-name">{{ $user->name }}</div>
                                <div class="user-role">{{ ucfirst($user->role ?? 'User') }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="contact-info">
                            <div class="contact-email">{{ $user->email }}</div>
                            <div class="contact-phone">{{ $user->phone ?? '+62 812-3456-7890' }}</div>
                        </div>
                    </td>
                    <td>
                        @php
                            $sleepStatus = ['Normal', 'Insomnia', 'Good', 'Excellent'];
                            $status = $sleepStatus[array_rand($sleepStatus)];
                            $statusClass = match($status) {
                                'Normal' => 'normal',
                                'Insomnia' => 'insomnia',
                                'Good' => 'good',
                                'Excellent' => 'excellent',
                                default => 'normal'
                            };
                        @endphp
                        <span class="sleep-status {{ $statusClass }}">{{ $status }}</span>
                    </td>
                    <td>
                        @php
                            $isActive = rand(0, 1);
                        @endphp
                        <span class="status-badge {{ $isActive ? 'active' : 'inactive' }}">
                            {{ $isActive ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="last-active">
                            {{ $user->updated_at?->diffForHumans() ?? '2 hours ago' }}
                        </div>
                    </td>
                    <td>
                        <a href="{{ route('dashboard.user.detail', $user->id) }}" class="btn-history">
                            <i class="bi bi-clock-history"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <!-- Demo Data -->
                @foreach([
                    ['name' => 'John Doe', 'email' => 'john@example.com', 'role' => 'Premium', 'sleep' => 'Normal', 'status' => true],
                    ['name' => 'Sarah Johnson', 'email' => 'sarah@example.com', 'role' => 'User', 'sleep' => 'Insomnia', 'status' => true],
                    ['name' => 'Michael Brown', 'email' => 'michael@example.com', 'role' => 'Premium', 'sleep' => 'Good', 'status' => false],
                    ['name' => 'Emily Davis', 'email' => 'emily@example.com', 'role' => 'User', 'sleep' => 'Excellent', 'status' => true],
                    ['name' => 'Robert Wilson', 'email' => 'robert@example.com', 'role' => 'User', 'sleep' => 'Normal', 'status' => true],
                    ['name' => 'Lisa Anderson', 'email' => 'lisa@example.com', 'role' => 'Premium', 'sleep' => 'Insomnia', 'status' => false],
                ] as $demoUser)
                <tr>
                    <td>
                        <div class="user-cell">
                            <div class="user-avatar">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($demoUser['name']) }}&background=14b8a6&color=fff&size=40" alt="{{ $demoUser['name'] }}">
                            </div>
                            <div class="user-info">
                                <div class="user-name">{{ $demoUser['name'] }}</div>
                                <div class="user-role">{{ $demoUser['role'] }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="contact-info">
                            <div class="contact-email">{{ $demoUser['email'] }}</div>
                            <div class="contact-phone">+62 812-3456-7890</div>
                        </div>
                    </td>
                    <td>
                        @php
                            $statusClass = match($demoUser['sleep']) {
                                'Normal' => 'normal',
                                'Insomnia' => 'insomnia',
                                'Good' => 'good',
                                'Excellent' => 'excellent',
                                default => 'normal'
                            };
                        @endphp
                        <span class="sleep-status {{ $statusClass }}">{{ $demoUser['sleep'] }}</span>
                    </td>
                    <td>
                        <span class="status-badge {{ $demoUser['status'] ? 'active' : 'inactive' }}">
                            {{ $demoUser['status'] ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="last-active">2 hours ago</div>
                    </td>
                    <td>
                        <a href="#" class="btn-history">
                            <i class="bi bi-clock-history"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Stats Cards with Icon */
    .stat-card {
        background: var(--card-bg);
        border-radius: 12px;
        padding: 1.25rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .stat-icon-wrapper {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .stat-icon-wrapper.blue {
        background: rgba(59, 130, 246, 0.2);
        color: #3b82f6;
    }

    .stat-icon-wrapper.green {
        background: rgba(34, 197, 94, 0.2);
        color: #22c55e;
    }

    .stat-icon-wrapper.teal {
        background: rgba(20, 184, 166, 0.2);
        color: #14b8a6;
    }

    .stat-icon-wrapper.red {
        background: rgba(239, 68, 68, 0.2);
        color: #ef4444;
    }

    .stat-info .stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
    }

    .stat-info .stat-label {
        font-size: 0.85rem;
        color: var(--text-secondary);
    }

    /* Filter Bar */
    .filter-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .search-box {
        position: relative;
        flex: 1;
        max-width: 400px;
    }

    .search-box i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-secondary);
    }

    .search-box input {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 0.75rem 1rem 0.75rem 2.75rem;
        color: var(--text-primary);
        width: 100%;
    }

    .search-box input:focus {
        outline: none;
        border-color: var(--accent-teal);
    }

    .filter-actions {
        display: flex;
        gap: 0.5rem;
    }

    .btn-filter {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        color: var(--text-primary);
        padding: 0.75rem 1rem;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-filter:hover {
        background: var(--surface-hover);
        color: var(--text-primary);
    }

    /* Table */
    .table-card {
        background: var(--card-bg);
        border-radius: 12px;
        overflow: hidden;
    }

    .user-table {
        margin: 0;
        color: var(--text-primary);
    }

    .user-table thead {
        background: rgba(255, 255, 255, 0.05);
    }

    .user-table thead th {
        border: none;
        padding: 1rem 1.25rem;
        font-weight: 600;
        color: var(--text-secondary);
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .user-table tbody tr {
        border-bottom: 1px solid var(--border-color);
        transition: background 0.2s;
    }

    .user-table tbody tr:hover {
        background: rgba(255, 255, 255, 0.03);
    }

    .user-table tbody tr:last-child {
        border-bottom: none;
    }

    .user-table tbody td {
        padding: 1rem 1.25rem;
        border: none;
        vertical-align: middle;
    }

    .user-cell {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .user-avatar img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
    }

    .user-name {
        font-weight: 500;
        color: var(--text-primary);
    }

    .user-role {
        font-size: 0.8rem;
        color: var(--text-secondary);
    }

    .contact-email {
        color: var(--text-primary);
    }

    .contact-phone {
        font-size: 0.8rem;
        color: var(--text-secondary);
    }

    .sleep-status {
        padding: 0.35rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .sleep-status.normal {
        background: rgba(59, 130, 246, 0.2);
        color: #3b82f6;
    }

    .sleep-status.insomnia {
        background: rgba(239, 68, 68, 0.2);
        color: #ef4444;
    }

    .sleep-status.good {
        background: rgba(34, 197, 94, 0.2);
        color: #22c55e;
    }

    .sleep-status.excellent {
        background: rgba(20, 184, 166, 0.2);
        color: #14b8a6;
    }

    .status-badge {
        padding: 0.35rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .status-badge.active {
        background: rgba(34, 197, 94, 0.2);
        color: #22c55e;
    }

    .status-badge.inactive {
        background: rgba(156, 163, 175, 0.2);
        color: #9ca3af;
    }

    .last-active {
        color: var(--text-secondary);
        font-size: 0.9rem;
    }

    .btn-history {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: rgba(20, 184, 166, 0.15);
        color: var(--accent-teal);
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        transition: all 0.2s;
    }

    .btn-history:hover {
        background: var(--accent-teal);
        color: white;
    }

    @media (max-width: 768px) {
        .filter-bar {
            flex-direction: column;
        }

        .search-box {
            max-width: 100%;
            width: 100%;
        }

        .filter-actions {
            width: 100%;
            justify-content: flex-end;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Simple search functionality
    document.getElementById('searchInput').addEventListener('input', function(e) {
        const searchValue = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('.user-table tbody tr');

        rows.forEach(row => {
            const userName = row.querySelector('.user-name')?.textContent.toLowerCase() || '';
            const userEmail = row.querySelector('.contact-email')?.textContent.toLowerCase() || '';

            if (userName.includes(searchValue) || userEmail.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
@endpush
