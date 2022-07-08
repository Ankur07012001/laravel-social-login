<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Mockery;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\BrowserKitTesting\TestCase as BaseTestCase;
use App\Providers\RouteServiceProvider;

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

    public function test_UserReceivesAnEmailWithAPasswordResetLink()
    {
        Notification::fake();
        $user = User::factory()->create([
            'email' => 'john@example.com',
        ]);

        $response = $this->post($this->passwordEmailPostRoute(), [
            'email' => 'john@example.com',
        ]);

        $this->assertNotNull($token = DB::table('password_resets')->first());
        // Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($token) {
        //     return Hash::check($notification->token, $token->token) === true;
        // });
    }

    public function testEmailIsRequired()
    {
        $response = $this->from($this->passwordEmailGetRoute())->post($this->passwordEmailPostRoute(), []);

        $response->assertRedirect($this->passwordEmailGetRoute());
        $response->assertSessionHasErrors('email');
    }

    public function testEmailIsAValidEmail()
    {
        $response = $this->from($this->passwordEmailGetRoute())->post($this->passwordEmailPostRoute(), [
            'email' => 'invalid-email',
        ]);

        $response->assertRedirect($this->passwordEmailGetRoute());
        $response->assertSessionHasErrors('email');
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

    public function testgoogleredirect()
    {
        $response = $this->get('/login/google');
        $response->assertStatus(302);
    }
    public function testfacebookredirect()
    {
        $response = $this->get('/login/facebook');
        $response->assertStatus(302);
    }
    public function testgithubredirect()
    {
        $response = $this->get('/login/github');
        $response->assertStatus(302);
    }
    // public function test_users_can_authenticate_using_the_login_screen()
    // {
    //     $user = User::factory()->create();

    //     $response = $this->post('/login', [
    //         'email' => $user->email,
    //         'password' => 'password',
    //     ]);

    //     $this->assertAuthenticated();
    // }

    public function testItCallsTheGoogleCallbackWithoutLoginOrRegister()
    {

        Socialite::shouldReceive('driver->stateless->user')->andReturn(true);

        $response = $this->get('login/google/callback');

        $this->followingRedirects()
            ->post('/login', ['email' => 'john@example.com'])
            ->assertStatus(500);
    }

    public function testItCallsTheFacebookCallbackWithoutLoginOrRegister()
    {

        Socialite::shouldReceive('driver->stateless->user')->andReturn(true);

        $response = $this->get('login/facebook/callback');

        $response->assertStatus(500);
    }

    public function testItCallsTheGithubCallbackWithoutLoginOrRegister()
    {

        Socialite::shouldReceive('driver->stateless->user')->andReturn(true);

        $response = $this->get('login/github/callback');

        $response->assertStatus(500);
    }
    public function testItCallsTheGoogleCallbackWithoutLogin()
    {
        $user = User::factory()->create();
        Socialite::shouldReceive('driver->stateless->user')->andReturn($user);
        $this->get('/login/google/callback')->assertRedirect('home');
    }
    public function testItCallsTheFacebookCallbackWithoutLogin()
    {


        $user = User::factory()->create();
        Socialite::shouldReceive('driver->stateless->user')->andReturn($user);
        $this->get('/login/facebook/callback')->assertRedirect('home');
    }
    public function testItCallsTheGithubCallbackWithoutLogin()
    {


        $user = User::factory()->create();
        Socialite::shouldReceive('driver->stateless->user')->andReturn($user);
        $this->get('/login/github/callback')->assertRedirect('home');
    }
}
