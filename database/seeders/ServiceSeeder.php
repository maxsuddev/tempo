<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Web Development',
                'slug' => 'web-development',
                'description' => 'We build modern, responsive websites and web applications using the latest technologies. From simple landing pages to complex enterprise platforms, our team delivers high-quality solutions tailored to your needs.',
                'icon' => 'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4',
                'feature_1' => 'Custom web application development',
                'feature_2' => 'Responsive and mobile-first design',
                'feature_3' => 'SEO optimized and fast loading',
            ],
            [
                'name' => 'Mobile App Development',
                'slug' => 'mobile-app-development',
                'description' => 'We create native and cross-platform mobile applications for iOS and Android. Our apps deliver seamless user experiences with robust performance and beautiful interfaces.',
                'icon' => 'M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z',
                'feature_1' => 'iOS and Android native apps',
                'feature_2' => 'Cross-platform with React Native/Flutter',
                'feature_3' => 'App store optimization and publishing',
            ],
            [
                'name' => 'UI/UX Design',
                'slug' => 'ui-ux-design',
                'description' => 'Our design team creates beautiful, user-friendly interfaces that enhance user experience. We focus on research-driven design that puts users first and drives engagement.',
                'icon' => 'M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01',
                'feature_1' => 'User research and wireframing',
                'feature_2' => 'Interactive prototyping',
                'feature_3' => 'Design systems and component libraries',
            ],
            [
                'name' => 'Cloud & DevOps',
                'slug' => 'cloud-devops',
                'description' => 'We help businesses migrate to the cloud and set up efficient DevOps pipelines. Our expertise in AWS, Azure, and GCP ensures reliable, scalable, and secure infrastructure.',
                'icon' => 'M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z',
                'feature_1' => 'Cloud migration and architecture',
                'feature_2' => 'CI/CD pipeline setup',
                'feature_3' => 'Monitoring and auto-scaling',
            ],
            [
                'name' => 'E-Commerce Solutions',
                'slug' => 'ecommerce-solutions',
                'description' => 'We build powerful e-commerce platforms that drive sales. From product catalogs to payment gateways, we create seamless shopping experiences that convert visitors into customers.',
                'icon' => 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z',
                'feature_1' => 'Custom storefront development',
                'feature_2' => 'Payment gateway integration',
                'feature_3' => 'Inventory and order management',
            ],
            [
                'name' => 'IT Consulting',
                'slug' => 'it-consulting',
                'description' => 'Our expert consultants provide strategic guidance on technology decisions. We help you choose the right tools, optimize processes, and build a technology roadmap for growth.',
                'icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z',
                'feature_1' => 'Technology strategy and planning',
                'feature_2' => 'System architecture review',
                'feature_3' => 'Digital transformation guidance',
            ],
            [
                'name' => 'Cybersecurity',
                'slug' => 'cybersecurity',
                'description' => 'Protect your business from cyber threats with our comprehensive security solutions. We conduct audits, implement safeguards, and provide ongoing monitoring to keep your data safe.',
                'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                'feature_1' => 'Security audits and penetration testing',
                'feature_2' => 'Vulnerability assessment',
                'feature_3' => '24/7 monitoring and incident response',
            ],
            [
                'name' => 'Data Analytics',
                'slug' => 'data-analytics',
                'description' => 'Turn your data into actionable insights with our analytics solutions. We build dashboards, implement tracking, and provide data-driven recommendations to optimize your business.',
                'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                'feature_1' => 'Custom dashboard development',
                'feature_2' => 'Business intelligence integration',
                'feature_3' => 'Predictive analytics and reporting',
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
