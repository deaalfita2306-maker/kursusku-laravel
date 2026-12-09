<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class NavbarRoleIndicatorTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_guest_role_indicator_across_public_pages(): void
    {
        foreach (['/', '/courses', '/pendaftaran', '/login'] as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
            $response->assertSeeInOrder(['data-testid="navbar-role-badge"', 'GUEST'], false);
        }
    }

    public function test_admin_sees_name_and_admin_role_indicator_across_pages(): void
    {
        $admin = User::create([
            'name' => 'Admin Navbar',
            'email' => 'admin-nav@kursusku.test',
            'role' => 'admin',
            'password' => Hash::make('AdminPass123!'),
        ]);

        $this->actingAs($admin);

        foreach (['/', '/admin/dashboard', '/courses', '/participants', '/profile'] as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
            $response->assertSee('Admin Navbar');
            $response->assertSeeInOrder(['data-testid="navbar-role-badge"', 'ADMIN'], false);
        }
    }

    public function test_operator_sees_name_and_operator_role_indicator_across_pages(): void
    {
        $operator = User::create([
            'name' => 'Operator Navbar',
            'email' => 'op-nav@kursusku.test',
            'role' => 'operator',
            'password' => Hash::make('OperatorPass123!'),
        ]);

        $this->actingAs($operator);

        foreach (['/', '/operator/dashboard', '/courses', '/participants', '/profile'] as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
            $response->assertSee('Operator Navbar');
            $response->assertSeeInOrder(['data-testid="navbar-role-badge"', 'OPERATOR'], false);
        }
    }

    public function test_user_sees_name_and_user_role_indicator_and_never_operator(): void
    {
        $user = User::create([
            'name' => 'Pengguna Navbar',
            'email' => 'user-nav@kursusku.test',
            'role' => 'user',
            'password' => Hash::make('UserPass123!'),
        ]);

        $this->actingAs($user);

        foreach (['/', '/dashboard', '/courses', '/profile'] as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
            $response->assertSee('Pengguna Navbar');
            $response->assertSeeInOrder(['data-testid="navbar-role-badge"', 'USER'], false);
            $response->assertDontSee('OPERATOR');
        }
    }
}
