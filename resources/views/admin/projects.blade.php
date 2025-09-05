@extends('layouts.admin')

@section('page-title', 'Projects Management')
@section('page-description', 'Track and manage all your projects')

@section('content')
<!-- Header Actions -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-3xl font-bold text-slate-800">Projects Management</h1>
        <p class="text-slate-600">Track project progress, deadlines, and team assignments</p>
    </div>
    <button class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
        New Project
    </button>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Total Projects</p>
                <p class="text-3xl font-bold text-slate-800">{{ count($data['projects']) }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m8 6V9a2 2 0 00-2-2H6a2 2 0 00-2 2v3a2 2 0 002 2h8a2 2 0 002-2z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">In Progress</p>
                <p class="text-3xl font-bold text-slate-800">{{ collect($data['projects'])->where('status', 'In Progress')->count() }}</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Completed</p>
                <p class="text-3xl font-bold text-slate-800">{{ collect($data['projects'])->where('status', 'Completed')->count() }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Avg Progress</p>
                <p class="text-3xl font-bold text-slate-800">{{ number_format(collect($data['projects'])->avg('progress'), 0) }}%</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Projects Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
    @foreach($data['projects'] as $project)
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6 hover:shadow-xl transition-shadow duration-300">
        <!-- Project Header -->
        <div class="flex items-start justify-between mb-4">
            <div>
                <h3 class="text-lg font-semibold text-slate-800">{{ $project['name'] }}</h3>
                <p class="text-sm text-slate-600">{{ $project['client'] }}</p>
            </div>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                @if($project['status'] === 'Completed') bg-green-100 text-green-800
                @elseif($project['status'] === 'In Progress') bg-blue-100 text-blue-800
                @elseif($project['status'] === 'Review') bg-purple-100 text-purple-800
                @else bg-orange-100 text-orange-800 @endif">
                {{ $project['status'] }}
            </span>
        </div>

        <!-- Progress Bar -->
        <div class="mb-4">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-slate-700">Progress</span>
                <span class="text-sm text-slate-600">{{ $project['progress'] }}%</span>
            </div>
            <div class="w-full bg-slate-200 rounded-full h-3">
                <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-3 rounded-full transition-all duration-300" 
                     style="width: {{ $project['progress'] }}%"></div>
            </div>
        </div>

        <!-- Deadline -->
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center text-sm text-slate-600">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Due: {{ date('M j, Y', strtotime($project['deadline'])) }}
            </div>
            <div class="text-sm {{ strtotime($project['deadline']) < time() && $project['status'] !== 'Completed' ? 'text-red-600' : 'text-slate-600' }}">
                @if(strtotime($project['deadline']) < time() && $project['status'] !== 'Completed')
                    Overdue
                @else
                    {{ ceil((strtotime($project['deadline']) - time()) / 86400) }} days left
                @endif
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <button class="text-blue-600 hover:text-blue-700 text-sm font-medium transition-colors duration-200">View</button>
                <button class="text-slate-600 hover:text-slate-700 text-sm font-medium transition-colors duration-200">Edit</button>
            </div>
            <div class="flex items-center -space-x-2">
                <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full border-2 border-white flex items-center justify-center">
                    <span class="text-white text-xs font-semibold">A</span>
                </div>
                <div class="w-8 h-8 bg-gradient-to-r from-green-500 to-teal-600 rounded-full border-2 border-white flex items-center justify-center">
                    <span class="text-white text-xs font-semibold">B</span>
                </div>
                <div class="w-8 h-8 bg-gradient-to-r from-orange-500 to-red-600 rounded-full border-2 border-white flex items-center justify-center">
                    <span class="text-white text-xs font-semibold">C</span>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Project Timeline Chart -->
<div class="mt-8 bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
    <h3 class="text-lg font-semibold text-slate-800 mb-4">Project Timeline</h3>
    <div class="w-full overflow-x-auto">
        <div style="width: 800px; height: 400px; min-width: 800px;">
            <canvas id="timelineChart" width="800" height="400"></canvas>
        </div>
    </div>
    <p class="text-sm text-slate-500 mt-4">*Fixed dimensions optimized for desktop viewing - scroll horizontally on smaller screens</p>
</div>

<script>
// Project Timeline Chart
const timelineCtx = document.getElementById('timelineChart').getContext('2d');
new Chart(timelineCtx, {
    type: 'bar',
    data: {
        labels: @json(collect($data['projects'])->pluck('name')),
        datasets: [{
            label: 'Progress %',
            data: @json(collect($data['projects'])->pluck('progress')),
            backgroundColor: [
                'rgba(59, 130, 246, 0.8)',
                'rgba(16, 185, 129, 0.8)',
                'rgba(245, 158, 11, 0.8)',
                'rgba(139, 92, 246, 0.8)'
            ],
            borderColor: [
                'rgb(59, 130, 246)',
                'rgb(16, 185, 129)',
                'rgb(245, 158, 11)',
                'rgb(139, 92, 246)'
            ],
            borderWidth: 2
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
                max: 100,
                ticks: {
                    callback: function(value) {
                        return value + '%';
                    }
                }
            }
        }
    }
});
</script>
@endsection