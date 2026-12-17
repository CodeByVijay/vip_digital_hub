<?php

function vipActiveServices(): array
{
    $services = [];
    foreach (siteRecords('service') as $service) {
        $id = trim((string) ($service['id'] ?? ''));
        $title = trim(str_replace(["\r", "\n"], ' ', (string) ($service['title'] ?? '')));
        if ($id !== '' && $title !== '') {
            $services[$id] = $title;
        }
    }
    return $services;
}

function vipEnquiryOptions(string $type, array $copy): array
{
    $result = ['selects' => ['country_code' => siteSetting('phone_options') ?: "+91 | India | in\n+1 | USA | us\n+44 | UK | gb\n+971 | UAE | ae\n+1-CA | Canada | ca\n+61 | Australia | au\n+65 | Singapore | sg\n+49 | Germany | de"]];

    if ($type === 'consultation') {
        $services = vipActiveServices();
        if ($services) {
            $lines = [' | Select a service...'];
            foreach ($services as $title) {
                $safe = str_replace('|', '/', $title);
                $lines[] = $safe . ' | ' . $safe;
            }
            $result['selects']['service'] = implode("\n", $lines);
        } else {
            $result['selects']['service'] = ' | No services currently available';
        }
    }
    if ($type === 'project') {
        $result['selects']['industry'] = $copy['options_industry'] ?? implode("\n", [
            'Real Estate | Real Estate',
            'Healthcare | Healthcare',
            'E-commerce & Retail | E-commerce & Retail',
            'Education | Education',
            'Hospitality | Hospitality',
            'Startups & B2B | Startups & B2B',
            'Manufacturing / Local Business | Manufacturing / Local Business',
        ]);
        $result['selects']['target_country'] = $copy['options_target_country'] ?? implode("\n", [
            'India | India',
            'United States (USA) | United States (USA)',
            'United Kingdom (UK) | United Kingdom (UK)',
            'United Arab Emirates (UAE) | United Arab Emirates (UAE)',
            'Canada | Canada',
            'Australia | Australia',
            'Global / Multiple Markets | Global / Multiple Markets',
        ]);
        $result['selects']['target_country'] = preg_replace('/(\|\s*)"(?: selected)?>/',
            '$1', $result['selects']['target_country']);
        $result['selects']['currency'] = $copy['options_currency'] ?? implode("\n", [
            'INR | INR (₹)',
            'USD | USD ($)',
            'GBP | GBP (£)',
            'AED | AED (د.إ)',
        ]);
        $result['budgets'] = [
            'INR' => $copy['options_budget_range'] ?? "₹25,000 – ₹50,000 | ₹25,000 – ₹50,000\n₹50,000 – ₹1,50,000 | ₹50,000 – ₹1,50,000\n₹1,50,000 – ₹5,00,000 | ₹1,50,000 – ₹5,00,000\n₹5,00,000+ | ₹5,00,000+",
            'USD' => $copy['options_budget_usd'] ?? "\$500 – \$1,500 | \$500 – \$1,500\n\$1,500 – \$3,500 | \$1,500 – \$3,500\n\$3,500 – \$8,000 | \$3,500 – \$8,000\n\$8,000+ | \$8,000+",
            'GBP' => $copy['options_budget_gbp'] ?? "£400 – £1,200 | £400 – £1,200\n£1,200 – £3,000 | £1,200 – £3,000\n£3,000 – £6,500 | £3,000 – £6,500\n£6,500+ | £6,500+",
            'AED' => $copy['options_budget_aed'] ?? "AED 2,000 – 5,000 | AED 2,000 – 5,000\nAED 5,000 – 12,000 | AED 5,000 – 12,000\nAED 12,000 – 30,000 | AED 12,000 – 30,000\nAED 30,000+ | AED 30,000+",
        ];
        $result['services'] = vipActiveServices();
    }
    return $result;
}
