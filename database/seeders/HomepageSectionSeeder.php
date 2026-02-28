<?php

namespace Database\Seeders;

use App\Models\HomepageSection;
use Illuminate\Database\Seeder;

class HomepageSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing sections
        HomepageSection::truncate();

        // Hero Section
        HomepageSection::create([
            'section_key' => 'hero',
            'title' => 'Build Your<br><span class="title-gradient">Financial Freedom</span>',
            'subtitle' => null,
            'description' => 'Join thousands of entrepreneurs creating passive income through our proven network marketing system powered by cutting-edge AI technology and real-time analytics.',
            'badge_text' => 'Trusted by 10,000+ entrepreneurs globally',
            'button_primary_text' => 'Start Free Trial',
            'button_primary_link' => route('register'),
            'button_secondary_text' => 'Watch Demo',
            'button_secondary_link' => route('page', 'how-it-works'),
            'image_url' => 'https://images.unsplash.com/photo-1551434678-e076c223a692?w=900&h=700&fit=crop&q=80',
            'order' => 1,
            'is_active' => true,
            'metadata' => [
                'trust_items' => [
                    [
                        'icon' => 'bi-cash-coin',
                        'value' => '$2.5M+',
                        'label' => 'Paid Out'
                    ],
                    [
                        'icon' => 'bi-globe2',
                        'value' => '150+',
                        'label' => 'Countries'
                    ],
                    [
                        'icon' => 'bi-star-fill',
                        'value' => '4.9/5',
                        'label' => 'Rating'
                    ]
                ],
                'stat_items' => [
                    [
                        'icon' => 'bi-graph-up-arrow',
                        'icon_class' => '',
                        'label' => 'Revenue Growth',
                        'value' => '+125%',
                        'trend_icon' => 'bi-arrow-up'
                    ],
                    [
                        'icon' => 'bi-people-fill',
                        'icon_class' => 'stat-icon-success',
                        'label' => 'Active Network',
                        'value' => '10,234',
                        'trend_icon' => 'bi-check-circle-fill'
                    ],
                    [
                        'icon' => 'bi-trophy-fill',
                        'icon_class' => 'stat-icon-warning',
                        'label' => 'Success Rate',
                        'value' => '94%',
                        'trend_icon' => 'bi-star-fill'
                    ]
                ]
            ]
        ]);

        // Stats Section
        HomepageSection::create([
            'section_key' => 'stats',
            'title' => null,
            'subtitle' => null,
            'description' => null,
            'badge_text' => null,
            'button_primary_text' => null,
            'button_primary_link' => null,
            'button_secondary_text' => null,
            'button_secondary_link' => null,
            'image_url' => null,
            'order' => 2,
            'is_active' => true,
            'metadata' => [
                'stat_items' => [
                    [
                        'icon' => 'bi-people-fill',
                        'icon_class' => 'icon-primary',
                        'value' => '10K+',
                        'label' => 'Active Members',
                        'trend_text' => '+12% this month'
                    ],
                    [
                        'icon' => 'bi-cash-coin',
                        'icon_class' => 'icon-success',
                        'value' => '$2.5M+',
                        'label' => 'Total Earnings',
                        'trend_text' => '+25% growth'
                    ],
                    [
                        'icon' => 'bi-globe2',
                        'icon_class' => 'icon-warning',
                        'value' => '150+',
                        'label' => 'Countries Worldwide',
                        'trend_text' => 'Global reach'
                    ],
                    [
                        'icon' => 'bi-headset',
                        'icon_class' => 'icon-info',
                        'value' => '24/7',
                        'label' => 'Expert Support',
                        'trend_text' => 'Always online'
                    ]
                ]
            ]
        ]);

        // Features Section
        HomepageSection::create([
            'section_key' => 'features',
            'title' => 'Everything You Need to <span class="title-highlight">Succeed</span>',
            'subtitle' => null,
            'description' => 'Our comprehensive platform provides all the tools, support, and infrastructure you need to build a thriving network marketing business and achieve financial independence.',
            'badge_text' => 'WHY CHOOSE US',
            'button_primary_text' => null,
            'button_primary_link' => null,
            'button_secondary_text' => null,
            'button_secondary_link' => null,
            'image_url' => null,
            'order' => 3,
            'is_active' => true,
            'metadata' => [
                'feature_items' => [
                    [
                        'title' => 'High Commission Rewards',
                        'description' => 'Earn up to 30% commission on direct referrals plus generous binary bonuses from your entire team\'s sales volume.',
                        'icon' => 'bi-cash-stack',
                        'size' => 'large',
                        'stats' => [
                            ['value' => '30%', 'label' => 'Direct Commission'],
                            ['value' => '10%', 'label' => 'Binary Bonus']
                        ]
                    ],
                    [
                        'title' => 'Smart Binary System',
                        'description' => 'AI-powered binary compensation plan for maximum earning potential with strategic placement.',
                        'icon' => 'bi-diagram-3-fill',
                        'size' => 'medium',
                        'link' => '#',
                        'link_text' => 'Learn more'
                    ],
                    [
                        'title' => 'Real-Time Analytics',
                        'description' => 'Monitor team growth, commissions, and genealogy through an intuitive dashboard with live updates.',
                        'icon' => 'bi-graph-up-arrow',
                        'size' => 'medium',
                        'link' => '#',
                        'link_text' => 'View dashboard'
                    ],
                    [
                        'title' => 'Bank-Level Security',
                        'description' => 'Your data and earnings protected with military-grade encryption, 2FA authentication, and secure payment processing.',
                        'icon' => 'bi-shield-fill-check',
                        'size' => 'large',
                        'gradient' => true,
                        'badges' => [
                            ['icon' => 'bi-shield-check', 'text' => 'SSL Encrypted'],
                            ['icon' => 'bi-lock-fill', 'text' => '2FA Enabled'],
                            ['icon' => 'bi-patch-check-fill', 'text' => 'SOC 2 Certified']
                        ]
                    ],
                    [
                        'title' => 'Expert Support',
                        'description' => '24/7 dedicated support team, comprehensive training materials, and personalized 1-on-1 coaching.',
                        'icon' => 'bi-people-fill',
                        'size' => 'small'
                    ],
                    [
                        'title' => 'Instant Withdrawals',
                        'description' => 'Withdraw via bank transfer, PayPal, or crypto with zero fees. Payments processed within 24 hours.',
                        'icon' => 'bi-lightning-charge-fill',
                        'size' => 'small'
                    ]
                ]
            ]
        ]);

        // CTA Section
        HomepageSection::create([
            'section_key' => 'cta',
            'title' => 'Ready to Transform<br><span class="title-gradient-alt">Your Life?</span>',
            'subtitle' => null,
            'description' => 'Start your journey to financial freedom today. No credit card required, no hidden fees. Begin earning in minutes with our proven system.',
            'badge_text' => 'Join 10,000+ Successful Entrepreneurs',
            'button_primary_text' => 'Create Free Account',
            'button_primary_link' => route('register'),
            'button_secondary_text' => null,
            'button_secondary_link' => null,
            'image_url' => null,
            'order' => 4,
            'is_active' => true,
            'metadata' => [
                'trust_features' => [
                    'Free forever',
                    'No credit card',
                    'Cancel anytime'
                ]
            ]
        ]);
    }
}
