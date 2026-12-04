<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $translations = [
            'videoflow-studio-ai-vietsub-thuyet-minh-dang-video' => [
                'name_en'             => 'VideoFlow Studio — AI Subtitle, TTS Voiceover & Multi-Platform Video Scheduler',
                'pricing_note_en'     => 'Personal license with setup guide & workflow customization',
                'summary_en'          => 'Desktop application that automates AI subtitle generation (Whisper), natural TTS voiceover, batch FFmpeg post-production, and multi-platform video scheduling.',
                'meta_title_en'       => 'VideoFlow Studio — AI Subtitle & FFmpeg Video Automation App | TechHub',
                'meta_description_en' => 'Automate Whisper AI subtitles, natural TTS voiceover, FFmpeg batch rendering, and video scheduling for TikTok, Reels & YouTube Shorts.',
                'packages_en'         => [
                    [
                        'name'        => 'Personal License (1 PC + Setup Guide)',
                        'price'       => 600000,
                        'description' => 'Complete installer, Whisper & FFmpeg setup guide, and ready-to-use subtitle templates.',
                    ],
                    [
                        'name'        => 'Custom Setup & Workflow Automation Package',
                        'price'       => 1500000,
                        'description' => '1-on-1 remote installation via UltraView/AnyDesk plus custom watermark, voice, and export presets.',
                    ],
                ],
                'features_en'         => [
                    'Whisper AI speech-to-text & context-aware subtitle translation',
                    'Natural Vietnamese & English TTS voiceover with auto-ducking BGM',
                    'Batch FFmpeg GPU rendering with custom fonts, borders & watermarks',
                    'Multi-platform export presets for TikTok, Reels & YouTube Shorts',
                    'Offline-first desktop app with zero monthly subscription fees',
                ],
            ],
            'nhan-thiet-ke-lap-trinh-website-tool-theo-yeu-cau' => [
                'name_en'             => 'Custom Website, Web App & Python Automation Tool Development',
                'pricing_note_en'     => 'Transparent milestone-based quote tailored to your requirements',
                'summary_en'          => 'Bespoke SEO-ready websites, full-stack web apps (Laravel, React, Vue, NestJS), and custom Python automation tools tailored to your business workflow.',
                'meta_title_en'       => 'Custom Website, Web App & Python Tool Development | TechHub',
                'meta_description_en' => 'Hire an Independent Developer for SEO websites, Laravel/React/Node.js web applications, REST APIs, and Python automation tools.',
                'packages_en'         => [
                    [
                        'name'        => 'Landing Page / Custom Utility Script',
                        'price'       => 1000000,
                        'description' => 'Fast-loading SEO landing page or focused Python automation script for a specific task.',
                    ],
                    [
                        'name'        => 'Full-Stack Business Website / Web App',
                        'price'       => 3500000,
                        'description' => 'Custom UI/UX, Admin CMS, database design, API integration & Docker/VPS deployment.',
                    ],
                ],
                'features_en'         => [
                    'Clean, maintainable architecture in Laravel, Node.js, React, Vue, or Python',
                    '100% unencrypted source code ownership upon delivery',
                    'Responsive mobile-first UI & technical SEO optimization',
                    'Direct 1-on-1 communication with the developer — no agency markup',
                    'Post-delivery warranty & Docker/VPS deployment support',
                ],
            ],
            'tu-van-ky-thuat-xay-dung-du-an-mau-do-an-cntt' => [
                'name_en'             => '1-on-1 IT Project Technical Consulting, Bug Fixing & Reference Prototype',
                'pricing_note_en'     => 'Flexible per-session mentoring or full reference architecture',
                'summary_en'          => '1-on-1 technical mentoring, debugging, database/architecture review, and reference prototype development for IT students and junior developers.',
                'meta_title_en'       => 'IT Project Technical Consulting & 1-on-1 Code Mentoring | TechHub',
                'meta_description_en' => 'Get 1-on-1 technical consulting, bug fixing, system design review, and reference prototypes for Laravel, Node.js, Python, and Java IT projects.',
                'packages_en'         => [
                    [
                        'name'        => '1-on-1 Debugging & Technical Consulting Session',
                        'price'       => 300000,
                        'description' => 'Live troubleshooting, architecture/database review, and code walkthrough.',
                    ],
                    [
                        'name'        => 'Reference Prototype + 1-on-1 Code Explanation',
                        'price'       => 1500000,
                        'description' => 'Working reference prototype with clean documentation and 1-on-1 explanation so you master every module.',
                    ],
                ],
                'features_en'         => [
                    'Database schema design (ERD) & REST API architecture review',
                    'Hands-on debugging for Laravel, Node.js, Python, Java & React',
                    '1-on-1 code walkthrough to help you confidently present & defend your project',
                    'Docker & cloud deployment guidance for live demo preparation',
                ],
            ],
        ];

        foreach ($translations as $slug => $data) {
            DB::table('showcase_products')
                ->where('slug', $slug)
                ->update([
                    'name_en'             => $data['name_en'],
                    'pricing_note_en'     => $data['pricing_note_en'],
                    'summary_en'          => $data['summary_en'],
                    'meta_title_en'       => $data['meta_title_en'],
                    'meta_description_en' => $data['meta_description_en'],
                    'packages_en'         => json_encode($data['packages_en'], JSON_UNESCAPED_UNICODE),
                    'features_en'         => json_encode($data['features_en'], JSON_UNESCAPED_UNICODE),
                    'updated_at'          => now(),
                ]);

            Cache::forget("showcase:detail:{$slug}");
        }
    }

    public function down(): void
    {
        // Keep translations intact on rollback
    }
};
