@extends('layouts.app')

@section('title', 'Admin Login - InnovaTech Solutions')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-100 to-blue-50 flex items-center justify-center px-4">
    <div class="max-w-md w-full">
        <!-- Login Card -->
        <div class="bg-white rounded-3xl shadow-2xl p-8 border border-slate-200">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <h2 class="text-3xl font-bold text-slate-800 mb-2">Admin Login</h2>
                <p class="text-slate-600">Access your admin dashboard</p>
            </div>

            <!-- Login Form -->
            <form action="/admin/login" method="POST" class="space-y-6">
                @csrf
                
                @if($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-red-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-red-800 text-sm font-medium">{{ $errors->first() }}</span>
                    </div>
                </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Email Address</label>
                    <input type="email" name="email" required class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter your email">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter your password">
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                    Sign In
                </button>
            </form>
        </div>

        <!-- Demo Credentials -->
        <div class="mt-8 bg-gradient-to-r from-blue-50 to-purple-50 rounded-2xl p-6 border border-blue-200">
            <h3 class="text-lg font-semibold text-slate-800 mb-4 flex items-center">
                <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                </svg>
                Demo Credentials
            </h3>
            <div class="space-y-3 text-sm">
                @foreach($credentials as $cred)
                <div class="bg-white/80 rounded-lg p-3 border border-blue-200/50">
                    <div class="flex justify-between items-center">
                        <div>
                            <div class="font-medium text-slate-800">{{ $cred['name'] }}</div>
                            <div class="text-slate-600">{{ $cred['role'] }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-blue-600 font-mono">{{ $cred['email'] }}</div>
                            <div class="text-slate-500 font-mono">{{ $cred['password'] }}</div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <p class="text-xs text-slate-500 mt-4">Click on any credential to use for login</p>
        </div>

        <!-- Back to Website -->
        <div class="text-center mt-6">
            <a href="/" class="text-slate-600 hover:text-blue-600 font-medium transition-colors duration-300">
                ← Back to Website
            </a>
        </div>
    </div>
</div>

<script>
// Auto-fill credentials on click
$('.bg-white\\/80').click(function() {
    const email = $(this).find('.text-blue-600').text();
    const password = $(this).find('.text-slate-500').text();
    $('input[name="email"]').val(email);
    $('input[name="password"]').val(password);
});
</script>
@endsection