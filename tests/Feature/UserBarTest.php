<?php

namespace Tests\Feature;

use App\Core\Models\User;
use Tests\TestCase;

class UserBarTest extends TestCase
{
    public function test_guest_does_not_see_the_bar(): void
    {
        $this->get('/')->assertOk()->assertDontSee('user-bar', false);
    }

    public function test_signed_in_user_sees_the_name_and_the_link_to_the_administration(): void
    {
        $user = new User(['first_name' => 'Jana', 'last_name' => '<b>Nová</b>']);

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('id="user-bar"', false)
            ->assertSee('Jana <b>Nová</b>')
            ->assertSee(url('/admin'));
    }
}
