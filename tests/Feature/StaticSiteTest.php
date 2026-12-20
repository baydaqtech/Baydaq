<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\TestCase;
use Inertia\Testing\AssertableInertia;

/**
 * The site is static: the landing and the project pages work without a database, and nothing
 * else (sign-in, admin, portal, suite, forms) is mounted.
 */
class StaticSiteTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Any database query would fail against this host.
        config(['database.connections.mysql.host' => 'no-such-host.invalid']);
    }

    public function test_the_landing_lists_our_projects_with_narpion_and_rassad(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Landing')
                ->where('work.5', ['slug' => 'narpion', 'href' => 'https://narpion-production-gulzbl.laravel.cloud', 'external' => true])
                ->where('work.6', ['slug' => 'rassad', 'href' => 'https://rassad-dev-qde5se.laravel.cloud', 'external' => true])
                ->where('copy.work.projects.narpion.name', 'ناربيون')
            );
    }

    public function test_a_project_page_opens(): void
    {
        $this->get('/work/nuzul?lang=en')->assertOk();
    }

    public function test_nothing_but_the_public_pages_is_served(): void
    {
        foreach (['/login', '/register', '/forgot-password', '/admin', '/app', '/suite', '/me', '/request/project', '/products', '/api/v1/usage'] as $path) {
            $this->get($path)->assertNotFound();
        }

        $this->post('/contact')->assertNotFound();
    }
}
