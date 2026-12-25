<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function services(): array
    {
        return [
            'seo-expert' => [
                'num' => '01',
                'slug' => 'seo-expert',
                'name' => 'SEO Expert',
                'short' => 'Technical & collection SEO',
                'color' => '#1E3A5F',
                'headline' => 'Technical SEO that grows organic revenue',
                'lead' => 'Fix crawl waste, canonical leaks, and thin Shopify collections so search compounds alongside paid media.',
                'metric' => '+214% organic clicks',
                'duration' => '6-month benchmark',
                'deliverables' => [
                    'Canonical cleanup for product & filtered collection URLs',
                    'Product, Offer, Review, and Breadcrumb JSON-LD schema',
                    'Keyword-mapped copy for high-margin collections',
                    'Internal linking hubs connecting guides to money pages',
                    'Core Web Vitals & mobile LCP engineering fixes',
                    'Monthly Search Console clicks & revenue reporting',
                ],
            ],
            'meta-ads' => [
                'num' => '02',
                'slug' => 'meta-ads',
                'name' => 'Meta Ads',
                'short' => 'Facebook & Instagram scaling',
                'color' => '#1F513B',
                'headline' => 'Profitable Facebook and Instagram ads',
                'lead' => 'Clean server-side tracking first, then weekly creative testing and disciplined scaling tied to blended MER.',
                'metric' => '4.1× ROAS',
                'duration' => '90-day benchmark',
                'deliverables' => [
                    'Meta Pixel + Conversions API deduplication (EMQ 8+)',
                    'Clean ABO creative testing vs. CBO winning scale split',
                    'Weekly UGC, static & hook testing briefs',
                    'Cold prospecting vs. warm retargeting structure',
                    'Fatigue monitoring and rapid angle rotation',
                    'Weekly blended MER & new-customer CPA review',
                ],
            ],
            'google-ads' => [
                'num' => '03',
                'slug' => 'google-ads',
                'name' => 'Google Ads',
                'short' => 'Search, Shopping & PMax',
                'color' => '#334155',
                'headline' => 'High-intent Search, Shopping and PMax',
                'lead' => 'Stop Performance Max from eating branded clicks. Clean Merchant Center feeds push spend to high-margin SKUs.',
                'metric' => '5.2× MER',
                'duration' => '4-month benchmark',
                'deliverables' => [
                    'Merchant Center disapproval, GTIN & shipping fixes',
                    'Shopping title optimization for high-intent queries',
                    'PMax brand exclusions & segmented Shopping tiers',
                    'GA4 enhanced conversions & primary Purchase goal QA',
                    'Weekly search-term pruning & negative keyword lists',
                    'Margin-aware bidding & budget reallocation',
                ],
            ],
            'shopify-store-management' => [
                'num' => '04',
                'slug' => 'shopify-store-management',
                'name' => 'Shopify Store',
                'short' => 'Management, speed & CRO',
                'color' => '#8B5E34',
                'headline' => 'Shopify operations built to convert',
                'lead' => 'Every paid click lands on your store. Strip bloated apps, tighten mobile PDPs, and test safely on preview themes.',
                'metric' => '+42% CVR',
                'duration' => '30-day benchmark',
                'deliverables' => [
                    'App audit & leftover theme.liquid script removal',
                    'Mobile LCP optimization (WebP, preload, lean CSS)',
                    'Above-the-fold PDP hierarchy, reviews & CTA clarity',
                    'Tiered bundles & cart upsells to lift AOV',
                    'Safe staging edits on duplicate preview themes',
                    'Ongoing merchandising, collections & QA',
                ],
            ],
        ];
    }

    public function caseStudies(): array
    {
        return [
            [
                'num' => '01',
                'cat' => 'seo',
                'badge' => 'SEO · 6 months',
                'source' => 'Search Console & GA4',
                'color' => '#1E3A5F',
                'title' => 'Shopify Apparel Store',
                'sub' => 'Canonical cleanup, collection copy, product schema',
                'metric' => '+214% clicks',
                'problem' => 'Duplicate filter URLs, slow mobile LCP, and thin collection pages holding back organic revenue.',
                'work' => 'Canonical cleanup, product & collection schema, keyword-mapped copy, and internal linking hubs.',
                'outcome' => 'Organic clicks tripled over 6 months and search became the #2 revenue channel.',
            ],
            [
                'num' => '02',
                'cat' => 'meta',
                'badge' => 'Meta Ads · 90 days',
                'source' => 'Ads Manager',
                'color' => '#1F513B',
                'title' => 'DTC Skincare Brand',
                'sub' => 'Pixel + CAPI deduplication and weekly creative sprints',
                'metric' => '4.1× ROAS',
                'problem' => 'Rising CPA and ad fatigue from unsegmented campaigns with incomplete server-side tracking.',
                'work' => 'Meta Pixel + Conversions API setup, weekly creative testing, and clean cold-vs-retargeting split.',
                'outcome' => 'Cut CPA by 34% while scaling monthly spend profitably from $8k to $28k.',
            ],
            [
                'num' => '03',
                'cat' => 'google',
                'badge' => 'Google Ads · 4 months',
                'source' => 'Google Ads & GMC',
                'color' => '#334155',
                'title' => 'Home Goods Store',
                'sub' => 'Merchant Center feed rebuild and PMax brand exclusions',
                'metric' => '5.2× MER',
                'problem' => 'Performance Max absorbing brand traffic while Merchant Center errors blocked top-margin SKUs.',
                'work' => 'Feed title optimization, brand exclusions, segmented Shopping campaigns, and enhanced conversions.',
                'outcome' => 'Cleared 100% of disapprovals and grew new-customer Google revenue by 2.6×.',
            ],
            [
                'num' => '04',
                'cat' => 'shopify',
                'badge' => 'Shopify · 30 days',
                'source' => 'Shopify Analytics',
                'color' => '#8B5E34',
                'title' => 'Supplement Store',
                'sub' => 'Removed 9 redundant apps, rebuilt mobile PDP & bundles',
                'metric' => '+42% CVR',
                'problem' => 'Bloated app stack slowing mobile pages and high drop-off on paid-traffic product pages.',
                'work' => 'Removed 9 redundant apps, rebuilt above-the-fold PDP layout, and introduced bundle pricing.',
                'outcome' => 'Mobile conversion rate rose from 1.9% to 2.7% within 30 days.',
            ],
        ];
    }

    public function pricingPlans(): array
    {
        return [
            [
                'tier' => 'Starter',
                'name' => 'Single Channel',
                'desc' => 'Focused execution on one door: SEO, Meta Ads, Google Ads, or Shopify speed & CRO.',
                'monthly' => 950,
                'quarterly' => 808,
                'featured' => false,
                'features' => [
                    'Full technical & tracking audit (Week 1)',
                    'Dedicated execution on 1 core channel',
                    'Bi-weekly Loom walkthrough & report',
                    'Direct Slack / WhatsApp communication',
                ],
                'cta' => 'Start with free audit',
                'href' => '/audit',
            ],
            [
                'tier' => 'Most balanced',
                'name' => 'Full-Stack Growth',
                'desc' => 'Meta + Google Ads paired with CAPI tracking, creative briefs, and Shopify CRO.',
                'monthly' => 1850,
                'quarterly' => 1573,
                'featured' => true,
                'features' => [
                    'Meta Ads + Google Ads management & scaling',
                    'Pixel + CAPI + GA4 enhanced conversions',
                    'Weekly creative testing briefs & hooks',
                    'Shopify PDP speed, bundles & CRO updates',
                    'Weekly live KPI sheet & Loom review',
                ],
                'cta' => 'Book discovery call',
                'href' => '/contact',
            ],
            [
                'tier' => 'Scale',
                'name' => 'All Four Doors',
                'desc' => 'Paid social, search & Shopping, ongoing technical SEO, and priority Liquid updates.',
                'monthly' => 2900,
                'quarterly' => 2465,
                'featured' => false,
                'features' => [
                    'Meta Ads, Google Ads & Merchant Center',
                    'Ongoing technical & collection SEO',
                    'Priority Shopify Liquid & landing page builds',
                    'Custom Looker Studio MER & profit dashboard',
                    'Priority same-day Slack support',
                ],
                'cta' => 'Apply for Scale',
                'href' => '/contact',
            ],
        ];
    }

    public function playbookData(): array
    {
        return [
            [
                'id' => 'seo',
                'num' => '01',
                'cat' => 'seo',
                'label' => 'SEO · 6 checks',
                'title' => 'Shopify Technical SEO Blueprint',
                'sub' => 'Canonicals, duplicate filter URLs, collection copy, and JSON-LD schema',
                'items' => [
                    'Ensure product URLs inside collections canonicalize to /products/handle',
                    'Noindex duplicate filter & tag parameter URLs wasting crawl budget',
                    'Add Product, Offer, AggregateRating, and BreadcrumbList JSON-LD schema',
                    'Write unique 150–300 word keyword-mapped intros on top revenue collections',
                    'Fix broken internal links, orphan pages, and 301 redirect chains',
                    'Verify Search Console sitemap, Core Web Vitals, and mobile usability',
                ],
            ],
            [
                'id' => 'meta',
                'num' => '02',
                'cat' => 'meta',
                'label' => 'Meta Ads · 5 checks',
                'title' => 'CAPI & Weekly Creative Matrix',
                'sub' => 'Event deduplication, EMQ checks, and ABO testing vs. CBO scaling',
                'items' => [
                    'Confirm Meta Pixel + Conversions API event deduplication (event_id match)',
                    'Push Event Match Quality (EMQ) above 8.0 for Purchase events',
                    'Separate Creative Testing (ABO) from Winning Scale (CBO / Advantage+)',
                    'Ship 3–5 new hook/angle variations every week before fatigue hits',
                    'Track blended MER and new-customer CPA alongside in-platform ROAS',
                ],
            ],
            [
                'id' => 'google',
                'num' => '03',
                'cat' => 'google',
                'label' => 'Google Ads · 5 checks',
                'title' => 'Merchant Center & Search Control',
                'sub' => 'Feed cleanup, Shopping titles, and Performance Max brand exclusions',
                'items' => [
                    'Resolve all Merchant Center disapprovals, GTIN warnings, and shipping mismatches',
                    'Rewrite Shopping titles: Brand + Product Type + Key Attribute + Size/Color',
                    'Add brand exclusions to Performance Max so branded Search stays clean',
                    'Enable GA4 Enhanced Conversions and verify primary Purchase goal only',
                    'Prune wasted search terms weekly using shared negative keyword lists',
                ],
            ],
            [
                'id' => 'shopify',
                'num' => '04',
                'cat' => 'shopify',
                'label' => 'Shopify · 5 checks',
                'title' => 'Sub-1.5s Mobile PDP Playbook',
                'sub' => 'App script cleanup, LCP image preloads, above-the-fold trust & bundles',
                'items' => [
                    'Uninstall unused apps and remove leftover script tags from theme.liquid',
                    'Preload LCP hero product image and serve WebP/AVIF at exact display dimensions',
                    'Place star rating, benefit bullets, price, and primary CTA above the mobile fold',
                    'Add tiered bundle pricing or free-shipping progress bar to lift AOV',
                    'Test every change on a duplicate preview theme before publishing live',
                ],
            ],
        ];
    }

    public function home(): View
    {
        return view('home', [
            'services' => array_values($this->services()),
            'caseStudies' => $this->caseStudies(),
            'plans' => $this->pricingPlans(),
            'playbooks' => $this->playbookData(),
        ]);
    }

    public function service(string $slug): View
    {
        $all = $this->services();
        abort_unless(isset($all[$slug]), 404);

        return view('service', [
            'service' => $all[$slug],
            'allServices' => array_values($all),
            'caseStudies' => array_values(array_filter(
                $this->caseStudies(),
                fn ($c) => str_starts_with($slug, $c['cat'])
            )),
        ]);
    }

    public function results(): View
    {
        return view('results', ['caseStudies' => $this->caseStudies()]);
    }

    public function pricing(): View
    {
        return view('pricing', ['plans' => $this->pricingPlans()]);
    }

    public function process(): View
    {
        return view('process');
    }

    public function playbooks(): View
    {
        return view('playbooks', ['playbooks' => $this->playbookData()]);
    }

    public function about(): View
    {
        return view('about');
    }

    public function contact(): View
    {
        return view('contact', ['services' => array_values($this->services())]);
    }

    public function audit(): View
    {
        return view('audit', ['services' => array_values($this->services())]);
    }

    public function legal(): View
    {
        return view('legal');
    }

    public function enquiries(): View
    {
        return view('enquiries', [
            'enquiries' => Enquiry::latest()->get(),
        ]);
    }

    public function submitEnquiry(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['nullable', 'in:contact,audit'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'store_url' => ['nullable', 'string', 'max:255'],
            'service' => ['nullable', 'string', 'max:80'],
            'budget' => ['nullable', 'string', 'max:80'],
            'message' => ['required', 'string', 'min:8', 'max:3000'],
        ]);

        $data['type'] = $data['type'] ?? 'contact';
        Enquiry::create($data);

        return back()->with('sent', $data['type'] === 'audit'
            ? 'Audit request received. I will send your 5-minute Loom walkthrough within one business day.'
            : 'Message received. I will reply within one business day.');
    }
}
