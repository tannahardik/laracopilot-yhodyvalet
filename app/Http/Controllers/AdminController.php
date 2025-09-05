<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    public function __construct()
    {
        // Simple session check
        if (!Session::get('admin_logged_in')) {
            redirect()->route('admin.login')->send();
        }
    }

    public function dashboard()
    {
        $data = [
            'stats' => [
                ['label' => 'Total Users', 'value' => '2,847', 'change' => '+12%', 'icon' => 'users', 'color' => 'blue'],
                ['label' => 'Active Projects', 'value' => '156', 'change' => '+8%', 'icon' => 'briefcase', 'color' => 'green'],
                ['label' => 'Revenue', 'value' => '$89,240', 'change' => '+23%', 'icon' => 'dollar', 'color' => 'purple'],
                ['label' => 'Support Tickets', 'value' => '23', 'change' => '-15%', 'icon' => 'support', 'color' => 'orange']
            ],
            'recentUsers' => [
                ['name' => 'John Smith', 'email' => 'john@example.com', 'status' => 'Active', 'joined' => '2024-01-15'],
                ['name' => 'Sarah Wilson', 'email' => 'sarah@example.com', 'status' => 'Active', 'joined' => '2024-01-14'],
                ['name' => 'Mike Johnson', 'email' => 'mike@example.com', 'status' => 'Pending', 'joined' => '2024-01-13'],
                ['name' => 'Emma Davis', 'email' => 'emma@example.com', 'status' => 'Active', 'joined' => '2024-01-12']
            ],
            'recentProjects' => [
                ['name' => 'E-commerce Platform', 'client' => 'TechCorp', 'status' => 'In Progress', 'progress' => 75],
                ['name' => 'Mobile App', 'client' => 'StartupXYZ', 'status' => 'Review', 'progress' => 90],
                ['name' => 'Website Redesign', 'client' => 'BusinessInc', 'status' => 'Planning', 'progress' => 25],
                ['name' => 'API Integration', 'client' => 'DataFlow', 'status' => 'Completed', 'progress' => 100]
            ]
        ];

        return view('admin.dashboard', compact('data'));
    }

    public function users()
    {
        $data = [
            'users' => [
                ['id' => 1, 'name' => 'John Smith', 'email' => 'john@example.com', 'role' => 'Admin', 'status' => 'Active', 'last_login' => '2024-01-15 10:30:00'],
                ['id' => 2, 'name' => 'Sarah Wilson', 'email' => 'sarah@example.com', 'role' => 'User', 'status' => 'Active', 'last_login' => '2024-01-14 15:45:00'],
                ['id' => 3, 'name' => 'Mike Johnson', 'email' => 'mike@example.com', 'role' => 'User', 'status' => 'Inactive', 'last_login' => '2024-01-10 09:15:00'],
                ['id' => 4, 'name' => 'Emma Davis', 'email' => 'emma@example.com', 'role' => 'Moderator', 'status' => 'Active', 'last_login' => '2024-01-15 14:20:00']
            ]
        ];

        return view('admin.users', compact('data'));
    }

    public function analytics()
    {
        $data = [
            'metrics' => [
                'pageViews' => ['current' => '45,678', 'previous' => '38,234', 'change' => '+19.5%'],
                'uniqueVisitors' => ['current' => '12,456', 'previous' => '10,987', 'change' => '+13.4%'],
                'bounceRate' => ['current' => '32.1%', 'previous' => '35.7%', 'change' => '-3.6%'],
                'avgSession' => ['current' => '4:32', 'previous' => '3:58', 'change' => '+14.2%']
            ]
        ];

        return view('admin.analytics', compact('data'));
    }

    public function projects()
    {
        $data = [
            'projects' => [
                ['id' => 1, 'name' => 'E-commerce Platform', 'client' => 'TechCorp', 'status' => 'In Progress', 'progress' => 75, 'deadline' => '2024-02-15'],
                ['id' => 2, 'name' => 'Mobile App Development', 'client' => 'StartupXYZ', 'status' => 'Review', 'progress' => 90, 'deadline' => '2024-01-30'],
                ['id' => 3, 'name' => 'Website Redesign', 'client' => 'BusinessInc', 'status' => 'Planning', 'progress' => 25, 'deadline' => '2024-03-01'],
                ['id' => 4, 'name' => 'API Integration', 'client' => 'DataFlow Systems', 'status' => 'Completed', 'progress' => 100, 'deadline' => '2024-01-10']
            ]
        ];

        return view('admin.projects', compact('data'));
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function reports()
    {
        return view('admin.reports');
    }
}