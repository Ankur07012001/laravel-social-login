<?php

namespace Tests\Unit;

use Tests\TestCase;


class RedirectTest extends TestCase
{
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
}
