<?php

require_once dirname(__DIR__) . '/admin/private/database.php';

// Keep the approved homepage available before the SQL import or if the database is unavailable.
$homepageContent = [
    'site_faqs' => [
        ['question' => 'What services does VIP Digital Hub provide?', 'answer' => 'We provide Social Media Marketing, Meta Ads, Google Ads, Search Engine Optimization (SEO), Performance Marketing, Lead Generation, Website Designing, Web Development, E-commerce Development, Android App Development, Graphic Designing, Branding, and Website Maintenance.'],
        ['question' => 'Do you work with international clients outside India?', 'answer' => 'Yes. While headquartered in Bhopal, India, we collaborate remotely with businesses across India as well as target markets including the USA, UK, UAE, Canada, and Australia.'],
        ['question' => 'How are advertising budgets and project timelines determined?', 'answer' => 'Budgets and timelines depend on your industry competition, target geography, and project scope. We define clear milestones and realistic budget benchmarks during your initial consultation.'],
        ['question' => 'Do you guarantee #1 Google rankings through SEO?', 'answer' => 'No ethical agency can guarantee specific Google rankings because search algorithms are controlled by Google. We commit to clean technical execution, thorough keyword strategy, quality content, and transparent reporting.'],
        ['question' => 'Do you provide ongoing support after website launch?', 'answer' => 'Yes. We offer ongoing website maintenance, performance monitoring, security updates, and continuous marketing optimization.'],
    ],
    'site_why_choose_us' => [
        ['title' => 'Business-Focused Strategies', 'description' => 'We align every campaign and website build with your revenue model, margins, and sales cycle—not vanity metrics.', 'icon_name' => 'target'],
        ['title' => 'Creative & Technical Depth', 'description' => 'Designers, performance marketers, and web/Android engineers collaborate directly so strategy never gets lost in translation.', 'icon_name' => 'code'],
        ['title' => 'Customized Solutions', 'description' => 'No cookie-cutter templates. Every funnel, brand system, and website is tailored to your market and audience.', 'icon_name' => 'check-circle-2'],
        ['title' => 'Transparent Communication', 'description' => 'Clear milestones, honest recommendations, and straightforward reporting without hidden jargon.', 'icon_name' => 'message-circle'],
        ['title' => 'Performance-Focused Approach', 'description' => 'From Core Web Vitals on your site to cost-per-qualified-lead in your ad accounts, speed and efficiency come first.', 'icon_name' => 'activity'],
        ['title' => 'Long-Term Growth Mindset', 'description' => 'We build scalable digital foundations designed to serve your business well beyond the initial launch.', 'icon_name' => 'trending-up'],
    ],
    'site_working_process' => [
        ['step_number' => '01', 'title' => 'Discover', 'description' => 'Understand your business model, goals, and constraints.'],
        ['step_number' => '02', 'title' => 'Research', 'description' => 'Audit competitors, search intent, and audience behavior.'],
        ['step_number' => '03', 'title' => 'Strategize', 'description' => 'Map channels, messaging, and technical architecture.'],
        ['step_number' => '04', 'title' => 'Create', 'description' => 'Design high-craft interfaces, brands, and ad creatives.'],
        ['step_number' => '05', 'title' => 'Execute', 'description' => 'Launch clean code, tracking pixels, and live campaigns.'],
        ['step_number' => '06', 'title' => 'Optimize', 'description' => 'Refine bids, creatives, and conversion paths using data.'],
        ['step_number' => '07', 'title' => 'Grow', 'description' => 'Scale winning channels sustainably across markets.'],
    ],
    'site_testimonials' => [
    ],
];

try {
    $websiteDb = adminDb();
    $imported = $websiteDb->query("SELECT 1 FROM site_content_imports WHERE import_name = 'homepage_content_v1'")->fetchColumn();
    if ($imported) {
        foreach (array_keys($homepageContent) as $contentTable) {
            $homepageContent[$contentTable] = $websiteDb->query(
                "SELECT * FROM $contentTable WHERE is_active = 1 ORDER BY sort_order, id"
            )->fetchAll();
        }
    }
} catch (Throwable $exception) {
    error_log('VIP homepage content unavailable: ' . $exception->getCode());
}

function homepageText(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
