<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use Illuminate\Http\Request;

class HomepageSectionController extends Controller
{
    /**
     * Display homepage sections management page
     */
    public function index()
    {
        $sections = HomepageSection::orderBy('order')->get();
        return view('admin.homepage-sections.index', compact('sections'));
    }

    /**
     * Show edit form for a section
     */
    public function edit(HomepageSection $section)
    {
        return view('admin.homepage-sections.edit', compact('section'));
    }

    /**
     * Update homepage section
     */
    public function update(Request $request, HomepageSection $section)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'badge_text' => 'nullable|string|max:255',
            'button_primary_text' => 'nullable|string|max:100',
            'button_primary_link' => 'nullable|string|max:255',
            'button_secondary_text' => 'nullable|string|max:100',
            'button_secondary_link' => 'nullable|string|max:255',
            'image_url' => 'nullable|string|max:255',
            'order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        // Handle metadata based on section type
        $metadata = $section->metadata ?? [];

        // Hero section stats (trust items)
        if ($section->section_key === 'hero') {
            $trustItems = [];
            if ($request->has('trust_items')) {
                foreach ($request->trust_items as $item) {
                    if (!empty($item['label'])) {
                        $trustItems[] = [
                            'icon' => $item['icon'] ?? 'bi bi-star-fill',
                            'value' => $item['value'] ?? '',
                            'label' => $item['label'] ?? '',
                        ];
                    }
                }
            }
            if (!empty($trustItems)) {
                $metadata['trust_items'] = $trustItems;
            }
        }

        // Stats section items
        if ($section->section_key === 'stats') {
            $statItems = [];
            if ($request->has('stat_items')) {
                foreach ($request->stat_items as $item) {
                    if (!empty($item['label'])) {
                        $statItems[] = [
                            'icon' => $item['icon'] ?? 'bi bi-star-fill',
                            'icon_class' => $item['icon_class'] ?? 'icon-primary',
                            'number' => $item['number'] ?? '',
                            'label' => $item['label'] ?? '',
                            'trend_text' => $item['trend_text'] ?? '',
                        ];
                    }
                }
            }
            if (!empty($statItems)) {
                $metadata['stat_items'] = $statItems;
            }
        }

        // Features section items
        if ($section->section_key === 'features') {
            $featureItems = [];
            if ($request->has('feature_items')) {
                foreach ($request->feature_items as $item) {
                    if (!empty($item['title'])) {
                        $featureItems[] = [
                            'icon' => $item['icon'] ?? 'bi bi-star-fill',
                            'title' => $item['title'] ?? '',
                            'description' => $item['description'] ?? '',
                            'size' => $item['size'] ?? 'medium', // small, medium, large
                            'link' => $item['link'] ?? '#',
                        ];
                    }
                }
            }
            if (!empty($featureItems)) {
                $metadata['feature_items'] = $featureItems;
            }
        }

        $validated['metadata'] = !empty($metadata) ? $metadata : null;

        $section->update($validated);

        return redirect()->route('admin.homepage-sections.index')
            ->with('success', ucfirst(str_replace('-', ' ', $section->section_key)) . ' section updated successfully!');
    }

    /**
     * Seed default homepage sections
     */
    public function seed()
    {
        $defaults = [
            [
                'section_key' => 'hero',
                'title' => 'Build Your Financial Freedom',
                'description' => 'Join thousands of entrepreneurs creating passive income through our proven network marketing system powered by cutting-edge AI technology and real-time analytics.',
                'badge_text' => 'Trusted by 10,000+ entrepreneurs globally',
                'button_primary_text' => 'Start Free Trial',
                'button_primary_link' => route('register'),
                'button_secondary_text' => 'Watch Demo',
                'button_secondary_link' => route('page', 'how-it-works'),
                'order' => 1,
                'is_active' => true,
                'metadata' => [
                    'trust_items' => [
                        ['icon' => 'bi bi-cash-coin', 'value' => '$2.5M+', 'label' => 'Paid Out'],
                        ['icon' => 'bi bi-globe2', 'value' => '150+', 'label' => 'Countries'],
                        ['icon' => 'bi bi-star-fill', 'value' => '4.9/5', 'label' => 'Rating'],
                    ]
                ]
            ],
            [
                'section_key' => 'stats',
                'title' => 'Our Impact',
                'order' => 2,
                'is_active' => true,
                'metadata' => [
                    'stat_items' => [
                        ['icon' => 'bi bi-people-fill', 'icon_class' => 'icon-primary', 'number' => '10K+', 'label' => 'Active Members', 'trend_text' => '+12% this month'],
                        ['icon' => 'bi bi-cash-coin', 'icon_class' => 'icon-success', 'number' => '$2.5M+', 'label' => 'Total Earnings', 'trend_text' => '+25% growth'],
                        ['icon' => 'bi bi-globe2', 'icon_class' => 'icon-warning', 'number' => '150+', 'label' => 'Countries Worldwide', 'trend_text' => 'Global reach'],
                        ['icon' => 'bi bi-headset', 'icon_class' => 'icon-info', 'number' => '24/7', 'label' => 'Expert Support', 'trend_text' => 'Always online'],
                    ]
                ]
            ],
            [
                'section_key' => 'features',
                'title' => 'Everything You Need to Succeed',
                'subtitle' => 'WHY CHOOSE US',
                'description' => 'Our comprehensive platform provides all the tools, support, and infrastructure you need to build a thriving network marketing business and achieve financial independence.',
                'order' => 3,
                'is_active' => true,
                'metadata' => [
                    'feature_items' => [
                        [
                            'icon' => 'bi bi-cash-stack',
                            'title' => 'High Commission Rewards',
                            'description' => 'Earn up to 30% commission on direct referrals plus generous binary bonuses from your entire team\'s sales volume.',
                            'size' => 'large',
                            'link' => '#'
                        ],
                        [
                            'icon' => 'bi bi-diagram-3-fill',
                            'title' => 'Smart Binary System',
                            'description' => 'AI-powered binary compensation plan for maximum earning potential with strategic placement.',
                            'size' => 'medium',
                            'link' => '#'
                        ],
                        [
                            'icon' => 'bi bi-graph-up-arrow',
                            'title' => 'Real-Time Analytics',
                            'description' => 'Monitor team growth, commissions, and genealogy through an intuitive dashboard with live updates.',
                            'size' => 'medium',
                            'link' => '#'
                        ],
                        [
                            'icon' => 'bi bi-shield-fill-check',
                            'title' => 'Bank-Level Security',
                            'description' => 'Your data and earnings protected with military-grade encryption, 2FA authentication, and secure payment processing.',
                            'size' => 'large',
                            'link' => '#'
                        ],
                        [
                            'icon' => 'bi bi-people-fill',
                            'title' => 'Expert Support',
                            'description' => '24/7 dedicated support team, comprehensive training materials, and personalized 1-on-1 coaching.',
                            'size' => 'small',
                            'link' => '#'
                        ],
                        [
                            'icon' => 'bi bi-lightning-charge-fill',
                            'title' => 'Instant Withdrawals',
                            'description' => 'Withdraw via bank transfer, PayPal, or crypto with zero fees. Payments processed within 24 hours.',
                            'size' => 'small',
                            'link' => '#'
                        ],
                    ]
                ]
            ],
            [
                'section_key' => 'cta',
                'title' => 'Ready to Transform Your Life?',
                'description' => 'Start your journey to financial freedom today. No credit card required, no hidden fees. Begin earning in minutes with our proven system.',
                'badge_text' => 'Join 10,000+ Successful Entrepreneurs',
                'button_primary_text' => 'Create Free Account',
                'button_primary_link' => route('register'),
                'order' => 4,
                'is_active' => true,
                'metadata' => []
            ],
        ];

        foreach ($defaults as $default) {
            HomepageSection::updateOrCreate(
                ['section_key' => $default['section_key']],
                $default
            );
        }

        return redirect()->route('admin.homepage-sections.index')
            ->with('success', 'Default homepage sections created successfully!');
    }
}
