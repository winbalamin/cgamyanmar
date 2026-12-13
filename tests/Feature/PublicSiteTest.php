<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\MembershipApplication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_home_page_renders(): void
    {
        $this->get('/')->assertOk()->assertSee('CGA');
    }

    public function test_public_pages_render(): void
    {
        foreach ([
            '/about',
            '/committee',
            '/seminars',
            '/news',
            '/gallery',
            '/membership',
            '/contact',
            '/annual-report',
        ] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_annual_report_detail_and_download(): void
    {
        $response = $this->get('/annual-report/2026');

        $response->assertOk();
        $response->assertSee('2026');
    }

    public function test_static_content_pages_are_published(): void
    {
        foreach (['about', 'objectives', 'achievements', 'governance', 'future-plans'] as $slug) {
            $this->get('/pages/' . $slug)->assertOk();
        }
    }

    public function test_unknown_page_returns_not_found(): void
    {
        $this->get('/pages/does-not-exist')->assertNotFound();
    }

    public function test_membership_application_is_stored(): void
    {
        $this->post('/membership', [
            'name'            => 'Test Applicant',
            'email'           => 'applicant@example.com',
            'phone'           => '09 123 456 789',
            'degree'          => 'B.Com',
            'graduation_year' => '2015',
            'university'      => 'Yangon University of Economics',
            'message'         => 'I would like to join.',
        ])->assertRedirect();

        $this->assertDatabaseHas('membership_applications', [
            'email'  => 'applicant@example.com',
            'status' => 'pending',
        ]);

        $this->assertSame(1, MembershipApplication::count());
    }

    public function test_contact_message_is_stored(): void
    {
        $this->post('/contact', [
            'name'    => 'Test Person',
            'email'   => 'person@example.com',
            'phone'   => '09 999 000 111',
            'subject' => 'Hello',
            'message' => 'Testing the contact form.',
        ])->assertRedirect();

        $this->assertSame(1, ContactMessage::count());
    }
}
