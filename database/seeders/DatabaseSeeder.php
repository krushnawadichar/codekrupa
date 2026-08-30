<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@codekrupa.com'],
            [
                'name' => 'CodeKrupa Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // Seed Sample Blogs if table is empty
        if (Blog::count() === 0) {
            Blog::create([
                'title' => 'Why Custom Software is Essential for Modern Business Growth',
                'slug' => 'why-custom-software-is-essential-for-modern-business-growth',
                'category' => 'Custom Software',
                'excerpt' => 'Discover how tailor-made software solutions streamline operations, eliminate licensing bottlenecks, and provide a competitive edge.',
                'content' => "In today's fast-paced digital ecosystem, off-the-shelf software often falls short of meeting unique business workflows. Custom software applications are specifically built to address your organizational needs, providing unparalleled scalability, iron-clad data security, and seamless integration with existing tools.\n\n### 1. Tailored to Your Specific Business Logic\nEvery enterprise has distinct operational requirements. Custom software eliminates redundant features and focuses squarely on what drives value for your clients and team.\n\n### 2. High Scalability & Zero Recurring License Bloat\nAs your customer base expands, off-the-shelf SaaS solutions quickly become prohibitively expensive with per-user licensing fees. Custom solutions scale effortlessly on modern cloud infrastructure.\n\n### 3. Fortified Security and Total IP Ownership\nWith custom code, your proprietary data and core algorithms remain entirely yours, reducing vulnerability vectors and satisfying stringent data compliance standards.",
                'featured_image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&q=80',
                'author_name' => 'Pravin K.',
                'status' => 'published',
                'read_time' => '5 min read',
                'published_at' => now()->subDays(2),
            ]);

            Blog::create([
                'title' => 'How Local Businesses in Nagpur are Thriving with Digital Transformation',
                'slug' => 'how-local-businesses-in-nagpur-are-thriving-with-digital-transformation',
                'category' => 'Local Business',
                'excerpt' => 'From retail shops and clinics to restaurants and manufacturers, local businesses are capturing more clients with custom web solutions.',
                'content' => "The transition from traditional brick-and-mortar operations to digitally enabled storefronts is no longer optional—it is a vital growth engine for local businesses across Maharashtra and India.\n\n### The Shift to Hyper-Local Online Search\nOver 80% of local consumers search for nearby services on Google before visiting. Businesses with responsive web apps, automated booking workflows, and WhatsApp integration convert inquiries into customers 3x faster.\n\n### Automated Billing and Inventory Management\nManual ledger bookkeeping is prone to human error and stock discrepancies. Custom cloud billing and inventory tools empower store owners to monitor real-time sales and automated GST invoicing right from their smartphones.\n\n### Building Trust and Brand Equity\nA polished, fast-loading website with customer testimonials and clear service pricing instantly establishes credibility against competitors.",
                'featured_image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=800&q=80',
                'author_name' => 'CodeKrupa Insights',
                'status' => 'published',
                'read_time' => '4 min read',
                'published_at' => now()->subDays(4),
            ]);

            Blog::create([
                'title' => 'ERP vs CRM: Which System Does Your Growing Enterprise Need First?',
                'slug' => 'erp-vs-crm-which-system-does-your-growing-enterprise-need-first',
                'category' => 'Enterprise Solutions',
                'excerpt' => 'Understanding the core differences between Enterprise Resource Planning and Customer Relationship Management systems.',
                'content' => "As businesses scale beyond spreadsheets, two foundational systems emerge: ERP (Enterprise Resource Planning) and CRM (Customer Relationship Management). While both drive efficiency, they serve distinct aspects of your organization.\n\n### What is CRM?\nCRM primarily targets the front-office operations—focusing on customer interactions, sales pipelines, marketing automation, customer support, and lead nurturing.\n\n### What is ERP?\nERP manages back-office operations—including supply chain, procurement, inventory tracking, HR payroll, accounting, and production manufacturing.\n\n### Which One Should You Prioritize?\n- If your main hurdle is acquiring leads and closing deals, start with a focused **CRM**.\n- If your operations are suffering from inventory mismatch, delayed fulfillment, or financial reporting friction, an integrated **ERP** system is the critical lever.\n\nAt CodeKrupa, we design unified systems that bridge CRM and ERP under a cohesive, secure dashboard.",
                'featured_image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800&q=80',
                'author_name' => 'Tech Architecture Team',
                'status' => 'published',
                'read_time' => '6 min read',
                'published_at' => now()->subDays(6),
            ]);
        }

        // Sample Inquiry if empty
        if (Inquiry::count() === 0) {
            Inquiry::create([
                'name' => 'Rahul Sharma',
                'email' => 'rahul@example.com',
                'phone' => '9876543210',
                'company' => 'Apex Logistics',
                'message' => 'We need a custom inventory management and billing portal with GST invoicing and WhatsApp notifications.',
                'status' => 'new',
                'created_at' => now()->subHours(5),
            ]);
        }
    }
}
