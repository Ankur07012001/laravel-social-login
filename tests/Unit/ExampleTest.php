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

    protected function passwordEmailPostRoute()
    {
        return route('password.email');
    }

    protected function passwordEmailGetRoute()
    {
        return route('password.email');
    }

    public function test_DoesNotSendPasswordResetEmail()
    {
        $this->doesntExpectJobs(ResetPassword::class);

        $this->post('password/email', ['email' => 'invalid@email.com']);
    }

    public function test_ChangesAUsersPassword()
    {
        $user = User::factory()->create();

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_NewPassword()
    {
        $oldPassword = 'passwordd';
        $newPassword = 'newoneooo';

        $user = User::factory()->create(['password' => Hash::make($oldPassword)]);

        $this->actingAs($user);

        $response = $this->call('Post', 'password/reset', array(
            '_token' => csrf_token(),
            'current_password' => $oldPassword,
            'new_password' => $newPassword,
            'repeat_new_password' => $newPassword,
        ));
        $response->assertStatus(302);
        $this->assertFalse(Hash::check($newPassword, $user->password));
    }
}
