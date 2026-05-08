<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'E-Commerce Platform',
                'slug' => 'e-commerce-platform',
                'description' => 'A full-stack e-commerce solution with payment integration, inventory management, and an admin dashboard. Built for a retail company to expand their online presence.',
                'image' => null,
                'technologies' => ['Laravel', 'Vue.js', 'MySQL', 'Stripe'],
                'status' => 'completed',
            ],
            [
                'title' => 'Mobile Banking App',
                'slug' => 'mobile-banking-app',
                'description' => 'A secure mobile banking application with biometric authentication, real-time transaction tracking, and budget management features for a fintech startup.',
                'image' => null,
                'technologies' => ['React Native', 'Node.js', 'MongoDB', 'Firebase'],
                'status' => 'completed',
            ],
            [
                'title' => 'SaaS Dashboard',
                'slug' => 'saas-dashboard',
                'description' => 'A comprehensive SaaS platform with analytics, user management, subscription billing, and real-time data visualization for a tech company.',
                'image' => null,
                'technologies' => ['Next.js', 'TypeScript', 'PostgreSQL', 'Tailwind CSS'],
                'status' => 'completed',
            ],
            [
                'title' => 'Healthcare Portal',
                'slug' => 'healthcare-portal',
                'description' => 'A patient management portal with appointment scheduling, medical records, telemedicine integration, and secure messaging for a healthcare provider.',
                'image' => null,
                'technologies' => ['Laravel', 'React', 'MySQL', 'WebRTC'],
                'status' => 'completed',
            ],
            [
                'title' => 'Food Delivery App',
                'slug' => 'food-delivery-app',
                'description' => 'A food delivery platform with restaurant management, real-time order tracking, driver dispatch system, and customer reviews for a local startup.',
                'image' => null,
                'technologies' => ['Flutter', 'Firebase', 'Google Maps API', 'Stripe'],
                'status' => 'completed',
            ],
            [
                'title' => 'Real Estate Platform',
                'slug' => 'real-estate-platform',
                'description' => 'A property listing and management platform with advanced search filters, virtual tours, agent dashboards, and lead management for a real estate company.',
                'image' => null,
                'technologies' => ['Laravel', 'Livewire', 'MySQL', 'Mapbox'],
                'status' => 'completed',
            ],
            [
                'title' => 'Learning Management System',
                'slug' => 'learning-management-system',
                'description' => 'An educational platform with course creation, video streaming, quizzes, progress tracking, and certification for an online education provider.',
                'image' => null,
                'technologies' => ['Django', 'React', 'PostgreSQL', 'AWS S3'],
                'status' => 'in_progress',
            ],
            [
                'title' => 'Inventory Management System',
                'slug' => 'inventory-management-system',
                'description' => 'A warehouse management system with barcode scanning, stock alerts, supplier management, and automated reordering for a logistics company.',
                'image' => null,
                'technologies' => ['Laravel', 'Vue.js', 'MySQL', 'Redis'],
                'status' => 'completed',
            ],
            [
                'title' => 'Social Media Analytics Tool',
                'slug' => 'social-media-analytics',
                'description' => 'A social media monitoring and analytics dashboard with sentiment analysis, competitor tracking, and automated reporting for a marketing agency.',
                'image' => null,
                'technologies' => ['Python', 'React', 'Elasticsearch', 'Docker'],
                'status' => 'in_progress',
            ],
            [
                'title' => 'Corporate Website Redesign',
                'slug' => 'corporate-website-redesign',
                'description' => 'A complete website redesign with modern UI, improved performance, multilingual support, and CMS integration for an enterprise corporation.',
                'image' => null,
                'technologies' => ['Next.js', 'Sanity CMS', 'Vercel', 'Tailwind CSS'],
                'status' => 'completed',
            ],
            [
                'title' => 'IoT Dashboard',
                'slug' => 'iot-dashboard',
                'description' => 'A real-time IoT monitoring dashboard with device management, data visualization, alerts, and automated reporting for a smart building project.',
                'image' => null,
                'technologies' => ['React', 'D3.js', 'InfluxDB', 'MQTT'],
                'status' => 'planning',
            ],
            [
                'title' => 'Fitness Tracking App',
                'slug' => 'fitness-tracking-app',
                'description' => 'A fitness and wellness application with workout plans, nutrition tracking, progress photos, and social features for a health tech startup.',
                'image' => null,
                'technologies' => ['Swift', 'Kotlin', 'Firebase', 'HealthKit'],
                'status' => 'planning',
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}
