<?php

namespace Tests\Unit;

use Tests\TestCase;
use Laravel\Socialite\Facades\Socialite;


class CallbackTest extends TestCase
{
  public function testItCallsTheGoogleCallback()
  {
    $arr = array("id" => "5", "email" => "ap07012001@gmail.com", "name" => "ankur", "provider_id" => "15", "avatar" => "https://lh3.googleusercontent.com/a/AItbvmmZNSWZKQ6SXA0NmpIamovFvg2rlhuHBmqKmt5j=s96-c");
    $user = (object)$arr;
    Socialite::shouldReceive('driver->stateless->user')->andReturn($user);
    $this->get('/login/google/callback')->assertRedirect('home');
  }
  public function testItCallsTheFacebookCallback()
  {
    $arr = array("id" => "5", "email" => "ap07012001@gmail.com", "name" => "ankur", "provider_id" => "15", "avatar" => "https://lh3.googleusercontent.com/a/AItbvmmZNSWZKQ6SXA0NmpIamovFvg2rlhuHBmqKmt5j=s96-c");
    $user = (object)$arr;
    Socialite::shouldReceive('driver->stateless->user')->andReturn($user);
    $this->get('/login/facebook/callback')->assertRedirect('home');
  }
  public function testItCallsTheGithubCallback()
  {

    $arr = array("id" => "5", "email" => "ap07012001@gmail.com", "name" => "ankur", "provider_id" => "15", "avatar" => "https://lh3.googleusercontent.com/a/AItbvmmZNSWZKQ6SXA0NmpIamovFvg2rlhuHBmqKmt5j=s96-c");
    $user = (object)$arr;
    Socialite::shouldReceive('driver->stateless->user')->andReturn($user);
    $this->get('/login/github/callback')->assertRedirect('home');
  }
}
