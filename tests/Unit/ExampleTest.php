<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     *
     * @return void
     */
    public function testBasicTest()
    {
        $this->assertTrue(true);
    }
    public function test_user_can_view_a_login_form()
    {
        $response = $this->get('/login');

        $response->assertSuccessful();
        $response->assertViewIs('auth.login');
    }
    public function test_user_cannot_view_a_login_form_when_authenticated()
    {
        $user = User::factory()->make();

        $response = $this->actingAs($user)->get('/login');

        $response->assertRedirect('/home');
        // $response->assertViewIs('home');
    }
    public function test_HomeView()
    {
        $response = $this->withoutMiddleware();
        $response = $this->get('/home');

        $response->assertStatus(200);

        $response->assertViewIs('home');
    }

    public function testuser()
    {

        $response = $this->get('api/user');

        $response->assertStatus(302);
    }
}
