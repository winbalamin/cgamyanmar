<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_screen(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/seminars')->assertRedirect(route('admin.login'));
    }

    public function test_the_login_screen_renders(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('CGA');
    }

    public function test_wrong_credentials_are_rejected(): void
    {
        $this->post('/admin/login', [
            'email'    => config('cga.admin.email'),
            'password' => 'not-the-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_the_configured_admin_can_sign_in(): void
    {
        $this->post('/admin/login', [
            'email'    => config('cga.admin.email'),
            'password' => config('cga.admin.password'),
        ])->assertRedirect(route('admin.dashboard'));

        $this->get('/admin')->assertOk();
    }
}
