<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function portfolio()
    {
        // For now, static list or just render the view. We can use an array of projects.
        $projects = [
            [
                'title' => 'School Management System',
                'description' => 'A comprehensive platform for schools to manage students, fees, and attendance.',
                'industry' => 'Education',
                'technology' => 'Laravel, Vue.js',
                'result' => 'Reduced administrative work by 40%',
                'slug' => 'school-management-system',
                'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'title' => 'Inventory Management System',
                'description' => 'A scalable system for tracking inventory across multiple warehouses.',
                'industry' => 'Retail',
                'technology' => 'Laravel, React',
                'result' => 'Improved stock accuracy to 99.9%',
                'slug' => 'inventory-management-system',
                'image' => 'https://images.unsplash.com/photo-1553413077-190dd305871c?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'title' => 'Smart Attendance System',
                'description' => 'Biometric and RFID-based attendance tracking for enterprises.',
                'industry' => 'Corporate',
                'technology' => 'Laravel, Python (Hardware Integration)',
                'result' => 'Automated payroll calculations',
                'slug' => 'smart-attendance-system',
                'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'title' => 'Blood Donation Matcher',
                'description' => 'An emergency platform connecting donors with patients in real-time.',
                'industry' => 'Healthcare',
                'technology' => 'Laravel, Pusher (WebSockets)',
                'result' => 'Saved 500+ lives in year one',
                'slug' => 'blood-donation-matcher',
                'image' => 'https://images.unsplash.com/photo-1536856136534-bb679c52a9aa?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'title' => 'AI Resume Builder',
                'description' => 'A SaaS platform that uses AI to generate tailored resumes.',
                'industry' => 'SaaS',
                'technology' => 'Laravel, OpenAI API',
                'result' => '10,000+ active monthly users',
                'slug' => 'ai-resume-builder',
                'image' => 'https://images.unsplash.com/photo-1586281380349-632531db7ed4?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'title' => 'Dynamic Pricing System',
                'description' => 'An algorithm-driven pricing engine for e-commerce stores.',
                'industry' => 'E-Commerce',
                'technology' => 'Laravel, Python',
                'result' => 'Increased revenue margins by 15%',
                'slug' => 'dynamic-pricing-system',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=600&auto=format&fit=crop'
            ],
        ];

        return view('pages.portfolio', compact('projects'));
    }

    public function portfolioDetails($slug)
    {
        // Mock data for the specific project
        $project = [
            'title' => ucwords(str_replace('-', ' ', $slug)),
            'slug' => $slug,
            'client' => 'Confidential',
            'duration' => '3 Months',
            'role' => 'Lead Developer',
            'industry' => 'Education',
            'overview' => 'Before this system, school management was done manually. Attendance tracking was slow, fee management was difficult, and data was scattered across physical ledgers and disparate Excel sheets.',
            'challenge' => 'The client had disparate systems that were manually synced, causing data discrepancies and huge administrative overhead. They needed a centralized digital platform.',
            'solution' => 'We developed a comprehensive, cloud-based School Management System. It acts as a single source of truth for administrators, teachers, and parents.',
            'features' => [
                'Student Management' => 'Complete digital profiles for every student.',
                'Attendance' => 'Real-time biometric and manual attendance tracking.',
                'Fee Tracking' => 'Automated invoice generation and payment gateways.',
                'Reports' => 'Customizable performance and financial reporting.',
                'Notifications' => 'Automated SMS/Email alerts for parents.',
                'Admin Dashboard' => 'Centralized control panel for management.'
            ],
            'technologies' => [
                'Laravel' => 'Chosen for its robust backend architecture and security features.',
                'Vue.js' => 'Used to create a dynamic, single-page application experience for the dashboard.',
                'MySQL' => 'Selected for reliable, relational data storage.',
                'Tailwind CSS' => 'Implemented for rapid, consistent UI development.'
            ],
            'results' => [
                'Faster Operations (40% reduction in admin time)',
                'Better Data Management and accuracy',
                'Reduced Manual Work across all departments',
                'Improved User Experience for parents and staff'
            ],
            'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=1200&auto=format&fit=crop',
            'screenshots' => [
                'desktop' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=800&auto=format&fit=crop',
                'tablet' => 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?q=80&w=800&auto=format&fit=crop',
                'mobile' => 'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?q=80&w=800&auto=format&fit=crop'
            ]
        ];

        $relatedProjects = [
            [
                'title' => 'Inventory Management System',
                'industry' => 'Retail',
                'slug' => 'inventory-management-system',
                'image' => 'https://images.unsplash.com/photo-1553413077-190dd305871c?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'title' => 'Smart Attendance System',
                'industry' => 'Corporate',
                'slug' => 'smart-attendance-system',
                'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'title' => 'AI Resume Builder',
                'industry' => 'SaaS',
                'slug' => 'ai-resume-builder',
                'image' => 'https://images.unsplash.com/photo-1586281380349-632531db7ed4?q=80&w=600&auto=format&fit=crop'
            ]
        ];
        
        return view('pages.portfolio-details', compact('project', 'relatedProjects'));
    }

    public function estimator()
    {
        return view('pages.estimator');
    }

    public function testimonials()
    {
        $page = request()->get('page', 1);
        $testimonials = \Illuminate\Support\Facades\Cache::remember('testimonials_page_' . $page, 600, function() {
            return \App\Models\Testimonial::where('is_hidden', false)
                                ->orderBy('is_featured', 'desc')
                                ->latest()
                                ->paginate(12);
        });
        return view('pages.testimonials', compact('testimonials'));
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function services()
    {
        $services = $this->getServicesList();
        return view('pages.services.index', compact('services'));
    }

    public function serviceLaravel()
    {
        $relatedServices = $this->getRelatedServices('laravel');
        return view('pages.services.laravel', compact('relatedServices'));
    }

    public function serviceCrm()
    {
        $relatedServices = $this->getRelatedServices('crm');
        return view('pages.services.crm', compact('relatedServices'));
    }

    public function serviceErp()
    {
        $relatedServices = $this->getRelatedServices('erp');
        return view('pages.services.erp', compact('relatedServices'));
    }

    public function serviceBusinessWebsite()
    {
        $relatedServices = $this->getRelatedServices('business-website');
        return view('pages.services.business-website', compact('relatedServices'));
    }

    public function serviceSchoolManagement()
    {
        $relatedServices = $this->getRelatedServices('school-management');
        return view('pages.services.school-management', compact('relatedServices'));
    }

    public function serviceSaas()
    {
        $relatedServices = $this->getRelatedServices('saas');
        return view('pages.services.saas', compact('relatedServices'));
    }

    public function serviceWebsiteOptimization()
    {
        $relatedServices = $this->getRelatedServices('website-optimization');
        return view('pages.services.website-optimization', compact('relatedServices'));
    }

    private function getRelatedServices(string $currentKey): array
    {
        return array_values(array_slice(
            array_filter($this->getServicesList(), fn ($service) => $service['key'] !== $currentKey),
            0,
            3
        ));
    }

    private function getServicesList(): array
    {
        return [
            [
                'key' => 'business-website',
                'route' => 'services.business-website',
                'short_label' => 'Business Websites',
                'badge' => 'Web Presence',
                'title' => 'Business Websites',
                'headline' => 'Websites That Convert Visitors into Clients',
                'short_desc' => 'High-conversion, fast, and SEO-ready websites built to establish authority and generate leads.',
                'description' => 'Your website is your 24/7 salesperson. We build custom, lightning-fast business websites that establish trust, look stunning on every device, and turn visitors into real inquiries.',
                'benefits' => ['Professional Online Presence', 'High Lead Generation', 'SEO Ready Architecture'],
                'features' => [
                    ['title' => 'Blazing Fast Speed', 'desc' => 'Every image, script, and page is optimized for instant loading and better Google rankings.'],
                    ['title' => 'Mobile Optimized', 'desc' => 'Responsive layouts that look sharp and work smoothly on phones, tablets, and desktops.'],
                    ['title' => 'SEO Foundations', 'desc' => 'Clean semantic HTML, meta tags, sitemap, and schema markup built in from day one.'],
                    ['title' => 'Lead-Focused Design', 'desc' => 'Clear CTAs, inquiry forms, WhatsApp integration, and trust sections that convert traffic.'],
                ],
                'ideal_for' => 'Startups, Agencies, Local Businesses & Consultants',
                'highlights' => [
                    ['label' => 'Speed', 'value' => 'Fast Load'],
                    ['label' => 'Devices', 'value' => '100% Responsive'],
                    ['label' => 'Visibility', 'value' => 'SEO Ready'],
                ],
                'cta_label' => 'Get a Website Proposal',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s-1.343-9 3-9m-9 9a9 9 0 019-9"></path>',
            ],
            [
                'key' => 'school-management',
                'route' => 'services.school-management',
                'short_label' => 'School Management',
                'badge' => 'EdTech Solutions',
                'title' => 'School Management System',
                'headline' => 'Modern Campus ERP Without Per-Student Fees',
                'short_desc' => 'Complete educational ERP connecting admins, teachers, students, and parents in one portal.',
                'description' => 'Bring administrators, teachers, students, and parents together on one secure platform. You own the software — add unlimited students and staff without recurring per-student licensing fees.',
                'benefits' => ['Automated Attendance Tracking', 'Integrated Fees Management', 'Secure Student Records'],
                'features' => [
                    ['title' => 'Automated Attendance', 'desc' => 'Track daily student and staff attendance digitally with instant absence alerts.'],
                    ['title' => 'Fee Management & Receipts', 'desc' => 'Online payments, automated fee dues tracking, invoices, and instant receipts.'],
                    ['title' => 'Exams & Gradebooks', 'desc' => 'Board-specific formulas, marks entry, and automated report card generation.'],
                    ['title' => 'Parent-Teacher Portal', 'desc' => 'Notices, homework updates, library, transport tracking, and direct communication.'],
                ],
                'ideal_for' => 'Schools, Coaching Institutes, Colleges & Academies',
                'highlights' => [
                    ['label' => 'Attendance', 'value' => 'Automated'],
                    ['label' => 'Fees', 'value' => 'Online Payments'],
                    ['label' => 'Licensing', 'value' => 'No Per-Student Fee'],
                ],
                'cta_label' => 'Request a Demo',
                'icon' => '<path d="M12 14l9-5-9-5-9 5 9 5z"></path><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path>',
            ],
            [
                'key' => 'crm',
                'route' => 'services.crm',
                'short_label' => 'CRM Development',
                'badge' => 'Custom CRM Solutions',
                'title' => 'CRM Development',
                'headline' => 'Manage Leads & Close Deals Faster',
                'short_desc' => 'Custom sales pipelines and customer management platforms with zero per-user licensing fees.',
                'description' => 'Stop forcing your team into rigid off-the-shelf CRMs. We build custom Customer Relationship Management systems tailored exactly to how your sales team captures, tracks, and closes deals.',
                'benefits' => ['Centralized Customer Data', 'Sales Pipeline Tracking', 'Automated Follow-ups'],
                'features' => [
                    ['title' => 'No Per-User Fees', 'desc' => 'Own your CRM outright and onboard unlimited team members without monthly seat charges.'],
                    ['title' => 'Exact Workflow Match', 'desc' => 'Custom deal stages, lead sources, notes, timelines, and permissions built for your process.'],
                    ['title' => 'Automated Follow-ups', 'desc' => 'Never miss a hot lead with reminders, status tracking, and instant notifications.'],
                    ['title' => 'Seamless Integrations', 'desc' => 'Connect directly with your website forms, ERP, WhatsApp, email, and accounting tools.'],
                ],
                'ideal_for' => 'Sales Teams, Real Estate, Agencies & B2B Companies',
                'highlights' => [
                    ['label' => 'Leads', 'value' => 'Pipeline View'],
                    ['label' => 'Users', 'value' => 'Unlimited Seats'],
                    ['label' => 'APIs', 'value' => 'Full Sync'],
                ],
                'cta_label' => 'Discuss Your CRM',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>',
            ],
            [
                'key' => 'erp',
                'route' => 'services.erp',
                'short_label' => 'ERP Development',
                'badge' => 'Enterprise Solutions',
                'title' => 'ERP Development',
                'headline' => 'Unify Your Entire Business in One System',
                'short_desc' => 'Unified inventory, HRMS, finance, and analytics software tailored to your enterprise.',
                'description' => 'Replace scattered Excel sheets and disconnected software with one custom ERP system. Connect inventory, HR, finance, and leadership analytics in real time across every department.',
                'benefits' => ['Resource Optimization', 'Real-time Analytics', 'Cross-department Sync'],
                'features' => [
                    ['title' => 'Inventory & Supply Chain', 'desc' => 'Multi-warehouse stock tracking, automated reorder alerts, and vendor management.'],
                    ['title' => 'Human Resources (HRMS)', 'desc' => 'Payroll, attendance logs, leave management, and self-service employee portals.'],
                    ['title' => 'Finance & Accounting', 'desc' => 'Invoicing, GST billing, expense tracking, and custom financial statements.'],
                    ['title' => 'Business Intelligence', 'desc' => 'Executive KPI dashboards and real-time reports for faster decision-making.'],
                ],
                'ideal_for' => 'Manufacturers, Wholesalers, Retail Chains & Enterprises',
                'highlights' => [
                    ['label' => 'Inventory', 'value' => 'Multi-Warehouse'],
                    ['label' => 'HRMS', 'value' => 'Payroll & Staff'],
                    ['label' => 'Reports', 'value' => 'Live KPIs'],
                ],
                'cta_label' => 'Consult with an Expert',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>',
            ],
            [
                'key' => 'saas',
                'route' => 'services.saas',
                'short_label' => 'SaaS Development',
                'badge' => 'SaaS Product Engineering',
                'title' => 'SaaS Development',
                'headline' => 'Build Scalable Cloud Products Ready for Growth',
                'short_desc' => 'Multi-tenant cloud products with subscription billing, dashboards, and scalable architecture.',
                'description' => 'From MVP launch to multi-tenant B2B platforms, we engineer secure Software-as-a-Service products with recurring billing, role-based access, and infrastructure built to handle paying customers reliably.',
                'benefits' => ['Multi-tenant Architecture', 'Subscription Management', 'Scalable Infrastructure'],
                'features' => [
                    ['title' => 'Multi-Tenant Architecture', 'desc' => 'Isolated workspaces, team invites, and role-based access control for B2B & B2C users.'],
                    ['title' => 'Subscription Billing', 'desc' => 'Free trials, plan upgrades, invoicing, and Razorpay/Stripe webhook integrations.'],
                    ['title' => 'Admin & Analytics Panel', 'desc' => 'Super-admin dashboard to track tenants, revenue, feature usage, and support.'],
                    ['title' => 'Cloud-Ready Scaling', 'desc' => 'Clean REST APIs, queues, caching, and reliable deployment architecture from day one.'],
                ],
                'ideal_for' => 'Founders, Startups & Digital Product Companies',
                'highlights' => [
                    ['label' => 'Architecture', 'value' => 'Multi-Tenant'],
                    ['label' => 'Billing', 'value' => 'Subscriptions'],
                    ['label' => 'Uptime', 'value' => 'Cloud Ready'],
                ],
                'cta_label' => 'Launch Your SaaS',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>',
            ],
            [
                'key' => 'website-optimization',
                'route' => 'services.website-optimization',
                'short_label' => 'Optimization',
                'badge' => 'Speed & Performance',
                'title' => 'Website Optimization',
                'headline' => 'Turn Slow Sites Into Fast, High-Converting Assets',
                'short_desc' => 'Speed tuning, Core Web Vitals fixes, and technical SEO to boost rankings and conversions.',
                'description' => 'Every extra second of load time costs leads and Google rankings. We audit, tune, and optimize your existing website so it loads fast on mobile and desktop and converts more visitors.',
                'benefits' => ['Lightning Fast Load Times', 'Core Web Vitals Fixes', 'Conversion Rate Boost'],
                'features' => [
                    ['title' => 'Load Time Optimization', 'desc' => 'Image compression, lazy loading, CSS/JS cleanup, database tuning, and caching.'],
                    ['title' => 'Core Web Vitals Fixes', 'desc' => 'Fix LCP, INP, and CLS issues so your site passes Google page experience checks.'],
                    ['title' => 'Technical SEO Tuning', 'desc' => 'Clean meta tags, structured data, sitemap fixes, and mobile usability improvements.'],
                    ['title' => 'Conversion Improvements', 'desc' => 'Remove UX friction, sharpen CTAs, and improve form completion rates on mobile.'],
                ],
                'ideal_for' => 'Existing Websites, E-commerce Stores & High-Traffic Blogs',
                'highlights' => [
                    ['label' => 'Performance', 'value' => '95+ Target'],
                    ['label' => 'SEO', 'value' => '98+ Target'],
                    ['label' => 'Vitals', 'value' => 'Mobile First'],
                ],
                'cta_label' => 'Request a Speed Audit',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>',
            ],
            [
                'key' => 'laravel',
                'route' => 'services.laravel',
                'short_label' => 'Laravel Development',
                'badge' => 'Expert Laravel Agency',
                'title' => 'Laravel Development',
                'headline' => 'Custom, Secure Laravel Web Applications & APIs',
                'short_desc' => 'Robust, secure custom web applications, APIs, and enterprise portals built with Laravel.',
                'description' => 'We specialize in building high-performance, maintainable, and secure web applications using Laravel. From custom MVPs and REST APIs to complex enterprise portals, we write clean code built to last.',
                'benefits' => ['Enterprise Security', 'Custom API Development', 'Clean Scalable Code'],
                'features' => [
                    ['title' => 'Enterprise Security', 'desc' => 'Built-in protection against SQL injection, CSRF, and XSS with strict auth and role checks.'],
                    ['title' => 'High Performance', 'desc' => 'Redis/database caching, optimized Eloquent queries, and queued background jobs.'],
                    ['title' => 'REST APIs & Integrations', 'desc' => 'Connect mobile apps, React/Vue frontends, payment gateways, and third-party tools.'],
                    ['title' => 'Highly Scalable', 'desc' => 'Clean Laravel 12 architecture ready to grow smoothly on modern cloud hosting.'],
                ],
                'ideal_for' => 'Custom Web Apps, Admin Portals, APIs & Enterprise Platforms',
                'highlights' => [
                    ['label' => 'Framework', 'value' => 'Laravel 12.x'],
                    ['label' => 'Security', 'value' => 'Enterprise'],
                    ['label' => 'Code', 'value' => 'Clean & Tested'],
                ],
                'cta_label' => 'Start Your Project',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>',
            ],
        ];
    }
}
