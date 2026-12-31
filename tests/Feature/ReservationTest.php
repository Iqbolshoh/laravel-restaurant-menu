<?php

namespace Tests\Feature;

use App\Models\Reservation;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_a_guest_can_reserve_a_dish_and_sees_it_in_my_orders(): void
    {
        $this->post('/reservation', [
            'menu_id' => 1,
            'full_name' => 'Aziz Karimov',
            'phone' => '+998 90 123 45 67',
            'quantity' => 2,
        ])->assertRedirect('/reservation');

        $this->assertDatabaseHas('reservations', ['full_name' => 'Aziz Karimov', 'quantity' => 2]);
        $this->get('/reservation')->assertOk()->assertSee('Margherita Pizza')->assertSee('$25.98');
    }

    public function test_invalid_input_is_rejected_with_messages(): void
    {
        $this->from('/menu/1')->post('/reservation', [
            'menu_id' => 1,
            'full_name' => '',
            'quantity' => 50,
        ])->assertRedirect('/menu/1')->assertSessionHasErrors(['full_name', 'quantity']);

        $this->followingRedirects()->from('/menu/1')->post('/reservation', [
            'menu_id' => 1,
            'full_name' => '',
            'quantity' => 1,
        ])->assertSee('The full name field is required.');

        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_a_guest_does_not_see_or_delete_other_guests_reservations(): void
    {
        $other = Reservation::create(['menu_id' => 2, 'full_name' => 'Someone Else', 'phone' => '', 'quantity' => 1]);

        $this->get('/reservation')->assertOk()->assertDontSee('Someone Else');
        $this->delete("/reservation/{$other->id}")->assertNotFound();
        $this->assertModelExists($other);
    }

    public function test_a_guest_can_delete_their_own_reservation(): void
    {
        $this->post('/reservation', ['menu_id' => 3, 'full_name' => 'Malika', 'quantity' => 1]);
        $reservation = Reservation::firstOrFail();

        $this->delete("/reservation/{$reservation->id}")->assertRedirect('/reservation');
        $this->assertModelMissing($reservation);
    }
}
