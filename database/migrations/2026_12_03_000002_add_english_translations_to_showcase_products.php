<?php

declare(strict_types=1);

use Domain\Showcase\Entities\ShowcaseProduct;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('showcase_products')) {
            return;
        }

        Schema::table('showcase_products', function (Blueprint $table): void {
            if (! Schema::hasColumn('showcase_products', 'name_en')) {
                $table->string('name_en')->nullable()->after('name');
            }
            if (! Schema::hasColumn('showcase_products', 'pricing_note_en')) {
                $table->string('pricing_note_en')->nullable()->after('pricing_note');
            }
            if (! Schema::hasColumn('showcase_products', 'summary_en')) {
                $table->text('summary_en')->nullable()->after('summary');
            }
            if (! Schema::hasColumn('showcase_products', 'description_markdown_en')) {
                $table->longText('description_markdown_en')->nullable()->after('description_markdown');
            }
            if (! Schema::hasColumn('showcase_products', 'packages_en')) {
                $table->json('packages_en')->nullable()->after('packages');
            }
            if (! Schema::hasColumn('showcase_products', 'features_en')) {
                $table->json('features_en')->nullable()->after('features');
            }
            if (! Schema::hasColumn('showcase_products', 'meta_title_en')) {
                $table->string('meta_title_en')->nullable()->after('meta_title');
            }
            if (! Schema::hasColumn('showcase_products', 'meta_description_en')) {
                $table->text('meta_description_en')->nullable()->after('meta_description');
            }
        });

        $translations = [
            'valenzo-menswear-thoi-trang-nam-cao-cap' => [
                'name_en'                 => 'VALENZO Menswear — Full-Stack Luxury Fashion E-Commerce & Admin CMS',
                'pricing_note_en'         => 'Includes Full Source Code + Database + Admin CMS Panel',
                'summary_en'              => 'Full-stack Laravel luxury menswear e-commerce storefront featuring Color × Size variants, real-time inventory deduction, database vouchers, customer portal & Admin CMS.',
                'meta_title_en'           => 'VALENZO Menswear — Luxury Fashion E-Commerce Laravel Template | TechHub',
                'meta_description_en'     => 'Production-ready Laravel e-commerce template for fashion brands with variant stock management, vouchers, member accounts, and Admin CMS.',
                'packages_en'             => [
                    [
                        'name'        => 'Complete Source Code + Setup Guide',
                        'price'       => 2500000,
                        'description' => 'Full Laravel Storefront + Admin CMS source code, seeded database, and Docker/VPS deployment docs.',
                    ],
                    [
                        'name'        => 'Turnkey VPS Deployment & Custom Branding',
                        'price'       => 3800000,
                        'description' => 'Full installation on your server, HTTPS SSL setup, brand/logo customization & 1-on-1 handover.',
                    ],
                    [
                        'name'        => 'Custom UI & Payment Gateway Integration',
                        'price'       => 0,
                        'description' => 'Tailored design and payment/shipping integrations (Stripe, VNPay, MoMo, GHN/GHTK).',
                    ],
                ],
                'features_en'             => [
                    'High-contrast luxury editorial UI: Hero Slider, Flash Sale Countdown, Collection Filters, and interactive Color × Size Product Detail Page.',
                    'Smart cart, server-validated database vouchers (VALENZO10, VIP200K), tamper-proof server-side pricing, and transactional variant stock deduction.',
                    'Customer Portal (/login, /register, /account) with loyalty points, order history, and 4-stage live order tracking.',
                    'Complete /admin CMS: Revenue KPIs, Order Management (auto stock restore on cancel), Variant Stock Editor, Vouchers, Banners, Reviews & Showrooms.',
                ],
                'description_markdown_en' => "## 👔 VALENZO Menswear — Full-Stack Luxury E-Commerce\n\nA complete fashion retail platform built on Laravel with both an editorial storefront and an executive Admin CMS.\n\n### ✨ Included Modules\n- **Storefront:** Full-bleed Hero Slider, Flash Sale Countdown, Collection Filtering, Color × Size Product Detail.\n- **Cart & Checkout:** Server-validated DB vouchers, transactional inventory updates, and VAT invoice options.\n- **Member Portal (`/account`) & Order Tracking (`/orders/track`).**\n- **Admin CMS (`/admin`):** Dashboard KPIs, Orders, Products & Variant Inventory, Vouchers, Banners, Reviews & Showrooms.",
            ],
            'nha-khoa-aura-dat-lich-kham-chuan-y-khoa' => [
                'name_en'                 => 'AURA Dental — Medical Clinic Website, 0% Installment Pricing & Appointment Booking',
                'pricing_note_en'         => 'Includes Full Source Code + Installment Calculator + Clinic Admin CMS',
                'summary_en'              => 'Medical-grade dental & aesthetic clinic platform with interactive Before/After smile slider, categorized pricing + 0% installment calculator, cascading branch locator & appointment booking.',
                'meta_title_en'           => 'AURA Dental — Dental Clinic & Appointment Booking Laravel Template | TechHub',
                'meta_description_en'     => 'Full-stack Laravel dental clinic website with doctor directory, 0% installment calculator, branch filter, patient portal, and Admin CMS.',
                'packages_en'             => [
                    [
                        'name'        => 'Complete Source Code + Setup Guide',
                        'price'       => 2200000,
                        'description' => 'Full Laravel codebase + clinic database (services, doctors, pricing, branches) & Admin CMS.',
                    ],
                    [
                        'name'        => 'Turnkey VPS Deployment & Clinic Onboarding',
                        'price'       => 3500000,
                        'description' => 'Live deployment with SSL, custom branding, and pre-populated clinic branches & doctor profiles.',
                    ],
                    [
                        'name'        => 'Custom Clinic Chain Features & Reminders',
                        'price'       => 0,
                        'description' => 'Expand for multi-branch aesthetic hospitals with SMS/Zalo appointment reminders.',
                    ],
                ],
                'features_en'             => [
                    'High-trust medical UI (Deep Navy & Medical Blue) with interactive Before/After comparison slider and floating online support dock.',
                    'Categorized Pricing Tables with collapsible Table of Contents and live 0% Installment Calculator.',
                    'Cascading City → District branch locator and specialty-filterable Doctor Directory with direct booking.',
                    'Appointment booking (/dat-lich-hen), 3-step status lookup, Patient Portal (/account), and Clinic Admin CMS (/admin).',
                ],
                'description_markdown_en' => "## 🦷 AURA Dental — Medical Clinic & Appointment System\n\nPurpose-built for dental clinics, aesthetic centers, and medical chains focused on high appointment conversion.\n\n### ✨ Key Highlights\n- **High-Trust Clinical UX:** Scale stats, specialist doctor directory, collapsible TOC service guides.\n- **Conversion Tools:** Interactive Before/After slider, 0% installment calculator, branch/doctor/timeslot booking.\n- **Admin CMS (`/admin`):** Manage Appointments, Services, Pricing Tables, Doctors, Branches & Articles.",
            ],
            'azure-voyage-dat-du-thuyen-resort-5-sao' => [
                'name_en'                 => 'Azure Voyage — Luxury Halong Cruise & 5-Star Resort Booking Platform',
                'pricing_note_en'         => 'Includes Full Source Code + Multi-Amenity Filters + Cabin Selector + Admin CMS',
                'summary_en'              => 'Modern cruise & resort booking platform with floating pill search, multi-amenity sidebar filters, interactive cabin quantity stepper with live pricing, booking modal & Admin CMS.',
                'meta_title_en'           => 'Azure Voyage — Luxury Cruise & Resort Booking Laravel Template | TechHub',
                'meta_description_en'     => 'Full-stack Laravel travel & cruise booking system with multi-filter search, cabin price calculator, booking lookup, and Admin CMS.',
                'packages_en'             => [
                    [
                        'name'        => 'Complete Source Code + Setup Guide',
                        'price'       => 2800000,
                        'description' => 'Full Laravel travel booking codebase, seeded cruises/resorts/cabins database & deployment docs.',
                    ],
                    [
                        'name'        => 'Turnkey VPS Deployment & Custom Branding',
                        'price'       => 4200000,
                        'description' => 'Live VPS installation, HTTPS SSL, custom branding, and initial cruise/resort catalog setup.',
                    ],
                    [
                        'name'        => 'Custom Travel Agency & Payment Modules',
                        'price'       => 0,
                        'description' => 'Add flight booking, multi-day tour builder, PDF vouchers, or online payment gateways.',
                    ],
                ],
                'features_en'             => [
                    'Signature Aqua Teal pill UI with overlapping floating search card, gold rating pills, and interactive customer testimonial switcher.',
                    'Cruise (/tim-du-thuyen) & Hotel (/tim-khach-san) search pages with star rating, multi-amenity checkboxes, price range, and sorting.',
                    'Detail page featuring interactive Cabin/Room quantity stepper (- 0 +) with live total calculation and server-priced Booking Modal.',
                    'Member account (/account), 3-step booking tracker (/tra-cuu-dat-tour), and Admin CMS (/admin) for bookings, listings, reviews & blog.',
                ],
                'description_markdown_en' => "## ⚓ Azure Voyage — Luxury Cruise & Resort Booking\n\nDesigned for travel agencies, Halong Bay cruise operators, and boutique coastal resorts.\n\n### ✨ Core Capabilities\n- **Smart Search & Filtering:** Filter by destination, price range, star rating, and rich amenities.\n- **Interactive Cabin Booking:** Select multiple cabin suites with live pricing and server-side booking persistence.\n- **Admin CMS (`/admin`):** Revenue KPIs, Booking Status Management, Cruises/Hotels CRUD, Reviews & Travel Blog.",
            ],
            'thiet-ke-website-ban-hang-doanh-nghiep-laravel' => [
                'name_en'             => 'SEO-Ready Business & E-Commerce Website Design (Laravel)',
                'pricing_note_en'     => 'Detailed quote based on required features',
                'summary_en'          => 'Fast, SEO-optimized business websites, landing pages, and retail stores built with Laravel & React with a clean Admin panel.',
                'meta_title_en'       => 'SEO-Ready Laravel Business & E-Commerce Website Design | TechHub',
                'meta_description_en' => 'Custom SEO-optimized Laravel/React website design and clean source code handover.',
            ],
            'toolfb-studio-quan-ly-noi-dung-affiliate-da-kenh' => [
                'name_en'             => 'ToolFB Studio — Multi-Channel Content & Shopee Affiliate Desktop Manager',
                'pricing_note_en'     => 'Flexible personal & team packages available',
                'summary_en'          => 'Python desktop application helping creators organize posts, schedule content, and generate official Shopee Affiliate Open API links.',
                'meta_title_en'       => 'ToolFB Studio — Content & Affiliate Desktop App | TechHub',
                'meta_description_en' => 'Python desktop software for content management and official Shopee Affiliate Open API link generation.',
            ],
            'videoflow-studio-phu-de-vietsub-thuyet-minh-ai' => [
                'name_en'             => 'VideoFlow Studio — AI Subtitles, Voiceover TTS & Video Post-Production App',
                'pricing_note_en'     => 'Flexible personal & studio packages available',
                'summary_en'          => 'Desktop video workflow app powered by Whisper AI subtitles, natural TTS voiceover, and automated FFmpeg post-production.',
                'meta_title_en'       => 'VideoFlow Studio — AI Video Subtitle & TTS Desktop App | TechHub',
                'meta_description_en' => 'Automated AI subtitle generation, TTS dubbing, and FFmpeg video rendering desktop application.',
            ],
        ];

        foreach ($translations as $slug => $fields) {
            ShowcaseProduct::query()->where('slug', $slug)->update($fields);
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('showcase_products')) {
            return;
        }

        Schema::table('showcase_products', function (Blueprint $table): void {
            $cols = array_filter([
                'name_en', 'pricing_note_en', 'summary_en', 'description_markdown_en',
                'packages_en', 'features_en', 'meta_title_en', 'meta_description_en',
            ], fn (string $c): bool => Schema::hasColumn('showcase_products', $c));

            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
