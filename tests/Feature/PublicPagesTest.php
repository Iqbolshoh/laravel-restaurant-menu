<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_render(): void
    {
        $this->get('/')->assertOk()->assertSee('Why Choose Us');
        $this->get('/menu')->assertOk()->assertSee('Margherita Pizza');
        $this->get('/menu/1')->assertOk()->assertSee('Make a Reservation');
        $this->get('/reservation')->assertOk()->assertSee('No Orders Available');
    }

    public function test_unknown_dish_returns_404(): void
    {
        $this->get('/menu/999')->assertNotFound();
    }
}
