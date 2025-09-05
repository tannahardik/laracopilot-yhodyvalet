@extends('layouts.admin')

@section('page-title', 'Dashboard')
@section('page-description', 'Overview of your business metrics and activities')

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    @foreach($data['stats'] as $stat)
    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-shadow duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">{{ $stat['label'] }}</p>
                <p class="text-3xl font-bold text-slate-800">{{ $stat['value'] }}</p>
                <p class="text-sm text-{{ $stat['color'] }}-600 font-medium">{{ $stat['change'] }}</p>
            </div>
            <div class="w-12 h-12 bg-{{ $stat['color'] }}-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-{{ $stat['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    @if($stat['icon'] === 'users')
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                    @elseif($stat['icon'] === 'briefcase')
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m8 6V9a2 2 0 00-2-2H6a2 2 0 00-2 2v3a2 2 0 002 2h8a2 2 0 002-2z"/>
                    @elseif($stat['icon'] === 'dollar')
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                    @else
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    @endif
                </svg>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Revenue Chart -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-4">Monthly Revenue</h3>
        <div class="w-full overflow-x-auto">
            <div style="width: 500px; height: 300px; min-width: 500px;">
                <canvas id="revenueChart" width="500" height="300"></canvas>
            </div>
        </div>
        <p class="text-sm text-slate-500 mt-4">*Fixed dimensions optimized for desktop viewing</p>
    </div>

    <!-- Projects Chart -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-4">Project Status</h3>
        <div class="w-full overflow-x-auto">
            <div style="width: 500px; height: 300px; min-width: 500px;">
                <canvas id="projectsChart" width="500" height="300"></canvas>
            </div>
        </div>
        <p class="text-sm text-slate-500 mt-4">*Fixed dimensions optimized for desktop viewing</p>
    </div>
</div>

<!-- Recent Activity -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Recent Users -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-slate-800">Recent Users</h3>
            <a href="{{ route('admin.users') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">View All</a>
        </div>
        <div class="space-y-4">
            @foreach($data['recentUsers'] as $user)
            <div class="flex items-center space-x-4 p-3 rounded-xl hover:bg-slate-50 transition-colors duration-200">
                <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                    <span class="text-white font-semibold text-sm">{{ substr($user['name'], 0, 1) }}</span>
                </div>
                <div class="flex-1">
                    <div class="font-medium text-slate-800">{{ $user['name'] }}</div>
                    <div class="text-sm text-slate-600">{{ $user['email'] }}</div>
                </div>
                <div class="text-right">
                    <div class="text-sm font-medium {{ $user['status'] === 'Active' ? 'text-green-600' : 'text-orange-600' }}">
                        {{ $user['status'] }}
                    </div>
                    <div class="text-xs text-slate-500">{{ $user['joined'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Recent Projects -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-slate-800">Recent Projects</h3>
            <a href="{{ route('admin.projects') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">View All</a>
        </div>
        <div class="space-y-4">
            @foreach($data['recentProjects'] as $project)
            <div class="p-4 rounded-xl border border-slate-200 hover:border-blue-300 transition-colors duration-200">
                <div class="flex items-center justify-between mb-2">
                    <div class="font-medium text-slate-800">{{ $project['name'] }}</div>
                    <div class="text-sm font-medium 
                        @if($project['status'] === 'Completed') text-green-600
                        @elseif($project['status'] === 'In Progress') text-blue-600
                        @elseif($project['status'] === 'Review') text-purple-600
                        @else text-orange-600 @endif">
                        {{ $project['status'] }}
                    </div>
                </div>
                <div class="text-sm text-slate-600 mb-3">{{ $project['client'] }}</div>
                <div class="w-full bg-slate-200 rounded-full h-2">
                    <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-2 rounded-full" style="width: {{ $project['progress'] }}%"></div>
                </div>
                <div class="text-xs text-slate-500 mt-1">{{ $project['progress'] }}% Complete</div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<script>
// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
            label: 'Revenue',
            data: [12000, 19000, 15000, 25000, 22000, 30000],
            borderColor: 'rgb(59, 130, 246)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.4
        }]
    },
    options: {
        responsive: false,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '$' + value.toLocaleString();
                    }
                }
            }
        }
    }
});

// Projects Chart
const projectsCtx = document.getElementById('projectsChart').getContext('2d');
new Chart(projectsCtx, {
    type: 'doughnut',
    data: {
        labels: ['Completed', 'In Progress', 'Planning', 'Review'],
        datasets: [{
            data: [45, 25, 15, 15],
            backgroundColor: [
                '#10b981',
                '#3b82f6',
                '#f59e0b',
                '#8b5cf6'
            ]
        }]
    },
    options: {
        responsive: false,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>
@endsection