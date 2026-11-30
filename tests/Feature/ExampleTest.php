<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Halaman utama mengarahkan pengunjung ke halaman login.
     */
    public function test_homepage_redirects_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    /**
     * Halaman login dapat diakses tanpa login.
     */
    public function test_login_page_can_be_opened(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
    }
}
