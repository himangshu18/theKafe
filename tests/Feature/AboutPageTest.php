<?php

namespace Tests\Feature;

use Database\Seeders\KafeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_page_renders_authentic_kafe_story_and_real_photographs(): void
    {
        config(['kafe.owner_password' => 'local-test-owner-password']);
        $this->seed(KafeSeeder::class);

        $response = $this->get(route('about'));

        $response->assertOk();
        $response->assertSee('Brewing joy and');
        $response->assertSee('Jakhalabandha Highway');
        $response->assertSee('the-kafe-storefront-night');
        $response->assertSee('the-kafe-neon-logo-mascot');
        $response->assertSee('the-kafe-steamed-momos');
        $response->assertSee('Hand-Pleated Steamed Momos');
        $response->assertSee(route('order.index'));
        $response->assertSee(route('booking.create'));
        $response->assertDontSee('images.unsplash.com');
    }

    public function test_navbar_and_footer_link_to_dedicated_about_page(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee(route('about'));
    }
}
