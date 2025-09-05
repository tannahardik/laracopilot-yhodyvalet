@extends('layouts.admin')

@section('page-title', 'Analytics Dashboard')
@section('page-description', 'Track performance metrics and insights')

@section('content')
<!-- Analytics Overview -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    @foreach($data['metrics'] as $key => $metric)
    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600 capitalize">
                    {{ str_replace(['pageViews', 'uniqueVisitors', 'bounceRate', 'avgSession'], ['Page Views', 'Unique Visitors', 'Bounce Rate', 'Avg Session'], $key) }}
                </p>
                <p class="text-3xl font-bold text-slate-800">{{ $metric['current'] }}</p>
                <p class="text-sm font-medium {{ str_contains($metric['change'], '+') ? 'text-green-600' : 'text-red-600' }}">
                    {{ $metric['change'] }} from last month
                </p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    @if($key === 'pageViews')
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    @elseif($key === 'uniqueVisitors')
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                    @elseif($key === 'bounceRate')
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/>
                    @else
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    @endif
                </svg>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Traffic Chart -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-4">Website Traffic</h3>
        <div class="w-full overflow-x-auto">
            <div style="width: 500px; height: 300px; min-width: 500px;">
                <canvas id="trafficChart" width="500" height="300"></canvas>
            </div>
        </div>
        <p class="text-sm text-slate-500 mt-4">*Fixed dimensions optimized for desktop viewing</p>
    </div>

    <!-- Device Usage -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-4">Device Usage</h3>
        <div class="w-full overflow-x-auto">
            <div style="width: 500px; height: 300px; min-width: 500px;">
                <canvas id="deviceChart" width="500" height="300"></canvas>
            </div>
        </div>
        <p class="text-sm text-slate-500 mt-4">*Fixed dimensions optimized for desktop viewing</p>
    </div>
</div>

<!-- Detailed Analytics -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Top Pages -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-4">Top Pages</h3>
        <div class="space-y-4">
            <div class="flex items-center justify-between p-3 rounded-lg hover:bg-slate-50">
                <div>
                    <div class="font-medium text-slate-800">/home</div>
                    <div class="text-sm text-slate-600">Homepage</div>
                </div>
                <div class="text-right">
                    <div class="font-semibold text-slate-800">12,456</div>
                    <div class="text-sm text-green-600">+8.2%</div>
                </div>
            </div>
            <div class="flex items-center justify-between p-3 rounded-lg hover:bg-slate-50">
                <div>
                    <div class="font-medium text-slate-800">/services</div>
                    <div class="text-sm text-slate-600">Services Page</div>
                </div>
                <div class="text-right">
                    <div class="font-semibold text-slate-800">8,234</div>
                    <div class="text-sm text-green-600">+12.4%</div>
                </div>
            </div>
            <div class="flex items-center justify-between p-3 rounded-lg hover:bg-slate-50">
                <div>
                    <div class="font-medium text-slate-800">/about</div>
                    <div class="text-sm text-slate-600">About Us</div>
                </div>
                <div class="text-right">
                    <div class="font-semibold text-slate-800">5,678</div>
                    <div class="text-sm text-red-600">-2.1%</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Traffic Sources -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-4">Traffic Sources</h3>
        <div class="space-y-4">
            <div class="flex items-center justify-between p-3 rounded-lg hover:bg-slate-50">
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                    <div>
                        <div class="font-medium text-slate-800">Organic Search</div>
                        <div class="text-sm text-slate-600">Google, Bing, etc.</div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-semibold text-slate-800">45.2%</div>
                </div>
            </div>
            <div class="flex items-center justify-between p-3 rounded-lg hover:bg-slate-50">
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                    <div>
                        <div class="font-medium text-slate-800">Direct</div>
                        <div class="text-sm text-slate-600">Direct visits</div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-semibold text-slate-800">28.7%</div>
                </div>
            </div>
            <div class="flex items-center justify-between p-3 rounded-lg hover:bg-slate-50">
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-purple-500 rounded-full mr-3"></div>
                    <div>
                        <div class="font-medium text-slate-800">Social Media</div>
                        <div class="text-sm text-slate-600">Facebook, Twitter, etc.</div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-semibold text-slate-800">16.8%</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Real-time Activity -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-4">Real-time Activity</h3>
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-sm text-slate-600">Active Users</span>
                <span class="text-2xl font-bold text-green-600">127</span>
            </div>
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-slate-600">Current Sessions</span>
                    <span class="font-medium">89</span>
                </div>
                <div class="w-full bg-slate-200 rounded-full h-2">
                    <div class="bg-green-500 h-2 rounded-full" style="width: 70%"></div>
                </div>
            </div>
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-slate-600">Page Views (last hour)</span>
                    <span class="font-medium">234</span>
                </div>
                <div class="w-full bg-slate-200 rounded-full h-2">
                    <div class="bg-blue-500 h-2 rounded-full" style="width: 85%"></div>
                </div>
            </div>
            <div class="pt-2 border-t border-slate-200">
                <div class="text-xs text-slate-500">Last updated: just now</div>
            </div>
        </div>
    </div>
</div>

<script>
// Traffic Chart
const trafficCtx = document.getElementById('trafficChart').getContext('2d');
new Chart(trafficCtx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
        datasets: [{
            label: 'Page Views',
            data: [8000, 12000, 15000, 18000, 22000, 25000, 28000],
            borderColor: 'rgb(59, 130, 246)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.4,
            fill: true
        }, {
            label: 'Unique Visitors',
            data: [3000, 4500, 6000, 7200, 8500, 9800, 11200],
            borderColor: 'rgb(16, 185, 129)',
            backgroundColor: 'rgba(16, 185, 129, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: false,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Device Chart
const deviceCtx = document.getElementById('deviceChart').getContext('2d');
new Chart(deviceCtx, {
    type: 'doughnut',
    data: {
        labels: ['Desktop', 'Mobile', 'Tablet'],
        datasets: [{
            data: [55, 35, 10],
            backgroundColor: [
                '#3b82f6',
                '#10b981',
                '#f59e0b'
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