<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Reservation;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function admin(): User
    {
        return User::where('email', 'admin@example.com')->firstOrFail();
    }

    public function test_guests_are_sent_to_the_login_page(): void
    {
        foreach (['/admin', '/admin/menu', '/admin/menu/create', '/admin/menu/1/edit', '/admin/reservations'] as $url) {
            $this->get($url)->assertRedirect('/admin/login');
        }

        $this->delete('/admin/menu/1')->assertRedirect('/admin/login');
        $this->assertDatabaseHas('menus', ['id' => 1]);
    }

    public function test_staff_can_log_in_and_out(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('Sign in');

        $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'password'])
            ->assertRedirect('/admin');
        $this->assertAuthenticatedAs($this->admin());

        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_a_wrong_password_is_rejected(): void
    {
        $this->from('/admin/login')
            ->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'wrong'])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_pages_render_for_staff(): void
    {
        Reservation::create(['menu_id' => 1, 'full_name' => 'Aziz Karimov', 'phone' => '', 'quantity' => 2]);
        $this->actingAs($this->admin());

        $this->get('/admin')->assertOk();
        $this->get('/admin/menu')->assertOk()->assertSee('Menu Management');
        $this->get('/admin/menu/create')->assertOk();
        $this->get('/admin/menu/1/edit')->assertOk()->assertSee('Margherita Pizza');
        $this->get('/admin/reservations')->assertOk()->assertSee('Aziz Karimov')->assertSee('$25.98');
    }

    public function test_staff_can_create_update_and_delete_a_dish(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $this->post('/admin/menu', [
            'name' => 'Plov',
            'category' => 'Main Course',
            'price' => 9.5,
            'cooking_time' => '40-50 min',
            'rating' => 5,
            'description' => 'Rice with lamb and carrots.',
            'image' => UploadedFile::fake()->image('plov.jpg'),
        ])->assertRedirect('/admin/menu');

        $dish = Menu::where('name', 'Plov')->firstOrFail();
        Storage::disk('public')->assertExists($dish->image);

        $this->put("/admin/menu/{$dish->id}", [
            'name' => 'Samarkand Plov',
            'category' => 'Main Course',
            'price' => 11,
            'cooking_time' => '40-50 min',
            'rating' => 5,
            'description' => 'Rice with lamb and carrots.',
        ])->assertRedirect('/admin/menu');
        $this->assertDatabaseHas('menus', ['id' => $dish->id, 'name' => 'Samarkand Plov']);

        $this->delete("/admin/menu/{$dish->id}")->assertRedirect('/admin/menu');
        $this->assertModelMissing($dish);
        Storage::disk('public')->assertMissing($dish->image);
    }

    public function test_staff_can_delete_any_reservation(): void
    {
        $reservation = Reservation::create(['menu_id' => 1, 'full_name' => 'Aziz', 'phone' => '', 'quantity' => 1]);

        $this->actingAs($this->admin())
            ->delete("/admin/reservations/{$reservation->id}")
            ->assertRedirect('/admin/reservations');
        $this->assertModelMissing($reservation);
    }
}
