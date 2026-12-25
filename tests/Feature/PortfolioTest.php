<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_pages_return_ok(): void
    {
        foreach ([
            '/',
            '/seo-expert',
            '/meta-ads',
            '/google-ads',
            '/shopify-store-management',
            '/results',
            '/pricing',
            '/process',
            '/playbooks',
            '/about',
            '/contact',
            '/audit',
            '/legal',
            '/admin/enquiries',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_enquiry_submission_persists_to_database(): void
    {
        $this->post('/enquiries', [
            'type' => 'audit',
            'name' => 'Sara Ahmed',
            'email' => 'sara@example.com',
            'store_url' => 'https://example-store.com',
            'service' => 'SEO Expert',
            'budget' => '$1,000–$2,500',
            'message' => 'Looking to fix canonical issues and grow organic traffic.',
        ])->assertRedirect()->assertSessionHas('sent');

        $this->assertDatabaseHas('enquiries', [
            'email' => 'sara@example.com',
            'type' => 'audit',
        ]);
    }
}
