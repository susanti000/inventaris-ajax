<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Http\Request;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    public function test_admin_users_can_access_admin_routes(): void
    {
        $user = new User();
        $user->name = 'Admin';
        $user->email = 'admin@example.com';
        $user->role = 'admin';

        $this->actingAs($user);

        $middleware = new \App\Http\Middleware\RoleMiddleware();
        $request = Request::create('/admin/dashboard', 'GET');

        $response = $middleware->handle($request, function () {
            return response('allowed', 200);
        }, 'admin');

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('allowed', $response->getContent());
    }
}
