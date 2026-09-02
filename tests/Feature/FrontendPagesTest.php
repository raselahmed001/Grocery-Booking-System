<?php

namespace Tests\Feature;

use Tests\TestCase;

class FrontendPagesTest extends TestCase
{
    public function test_home_page_renders_the_blade_frontend(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Parameter-X', false)
            ->assertSee('jquery', false);
    }

    public function test_shop_and_auth_pages_render(): void
    {
        $this->get('/shop')->assertOk()->assertSee('This shop is for customers', false);
        $this->get('/login')->assertOk()->assertSee('user@example.com', false);
        $this->get('/register')->assertOk();
        $this->get('/orders')->assertOk();
    }

    public function test_locale_can_be_switched_to_bangla(): void
    {
        $this->from('/')->get('/locale/bn')->assertRedirect();

        $this->get('/')
            ->assertOk()
            ->assertSee('প্যারামিটার-এক্স গ্রোসারি', false);
    }
}
