<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'company' => [
                'name' => 'InnovaTech Solutions',
                'tagline' => 'Transforming Business Through Technology',
                'description' => 'Leading provider of innovative technology solutions for modern businesses.'
            ],
            'stats' => [
                ['label' => 'Happy Clients', 'value' => '500+', 'icon' => 'users'],
                ['label' => 'Projects Completed', 'value' => '1,200+', 'icon' => 'briefcase'],
                ['label' => 'Years Experience', 'value' => '15+', 'icon' => 'calendar'],
                ['label' => 'Team Members', 'value' => '50+', 'icon' => 'team']
            ],
            'services' => [
                [
                    'title' => 'Web Development',
                    'description' => 'Custom web applications built with cutting-edge technologies',
                    'icon' => 'code',
                    'features' => ['Responsive Design', 'Modern Frameworks', 'SEO Optimized']
                ],
                [
                    'title' => 'Mobile Apps',
                    'description' => 'Native and cross-platform mobile applications',
                    'icon' => 'mobile',
                    'features' => ['iOS & Android', 'Cross-Platform', 'App Store Ready']
                ],
                [
                    'title' => 'Cloud Solutions',
                    'description' => 'Scalable cloud infrastructure and deployment services',
                    'icon' => 'cloud',
                    'features' => ['AWS & Azure', 'Auto Scaling', '99.9% Uptime']
                ],
                [
                    'title' => 'Digital Strategy',
                    'description' => 'Comprehensive digital transformation consulting',
                    'icon' => 'strategy',
                    'features' => ['Business Analysis', 'Tech Roadmap', 'ROI Optimization']
                ]
            ],
            'testimonials' => [
                [
                    'name' => 'Sarah Johnson',
                    'position' => 'CEO, TechStart Inc.',
                    'content' => 'InnovaTech transformed our business with their innovative solutions. Exceptional quality and service.',
                    'rating' => 5
                ],
                [
                    'name' => 'Michael Chen',
                    'position' => 'CTO, DataFlow Systems',
                    'content' => 'Professional team, cutting-edge technology, and outstanding results. Highly recommended!',
                    'rating' => 5
                ],
                [
                    'name' => 'Emily Rodriguez',
                    'position' => 'Founder, GreenTech Solutions',
                    'content' => 'Their expertise in modern web technologies helped us scale our platform efficiently.',
                    'rating' => 5
                ]
            ]
        ];

        return view('welcome', compact('data'));
    }
}