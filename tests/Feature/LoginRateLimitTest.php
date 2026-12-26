<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginRateLimitTest extends TestCase
{
    public function test_login_is_limited_after_five_failed_attempts(): void
    {
        config([
            'admin.usuario' => 'admin',
            'admin.password' => Hash::make('correct-password'),
        ]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.attempt'), [
                'usuario' => 'admin',
                'password' => 'wrong-password',
            ])->assertStatus(302);
        }

        $this->post(route('login.attempt'), [
            'usuario' => 'admin',
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }
}