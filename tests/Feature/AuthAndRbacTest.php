<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('TPQ ANNUR BOGOR');
        $response->assertSee(route('home'));
    }

    public function test_landing_page_can_be_rendered(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('TPQ ANNUR');
        $response->assertSee('Ciapus, Kec. Tamansari');
        $response->assertSee(route('login'));
    }

    public function test_superadmin_can_authenticate_and_redirect_to_superadmin_dashboard(): void
    {
        $superadmin = User::factory()->create([
            'email' => 'kepala@tpqannur.com',
            'role' => 'superadmin',
        ]);

        $response = $this->post('/login', [
            'email' => 'kepala@tpqannur.com',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($superadmin);
        $response->assertRedirect(route('superadmin.dashboard'));
    }

    public function test_guru_can_authenticate_and_redirect_to_guru_dashboard(): void
    {
        $guru = User::factory()->create([
            'email' => 'guru@tpqannur.com',
            'role' => 'guru',
        ]);

        $response = $this->post('/login', [
            'email' => 'guru@tpqannur.com',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($guru);
        $response->assertRedirect(route('guru.dashboard'));
    }

    public function test_parent_can_authenticate_and_redirect_to_parent_dashboard(): void
    {
        $parent = User::factory()->create([
            'email' => 'wali@gmail.com',
            'role' => 'parent',
        ]);

        $response = $this->post('/login', [
            'email' => 'wali@gmail.com',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($parent);
        $response->assertRedirect(route('parent.dashboard'));
    }

    public function test_parent_cannot_access_superadmin_or_guru_dashboard(): void
    {
        $parent = User::factory()->create([
            'role' => 'parent',
        ]);

        $this->actingAs($parent)->get(route('superadmin.dashboard'))->assertStatus(403);
        $this->actingAs($parent)->get(route('guru.dashboard'))->assertStatus(403);
    }

    public function test_guru_cannot_access_superadmin_dashboard(): void
    {
        $guru = User::factory()->create([
            'role' => 'guru',
        ]);

        $this->actingAs($guru)->get(route('superadmin.dashboard'))->assertStatus(403);
    }

    public function test_superadmin_cannot_access_guru_dashboard(): void
    {
        $superadmin = User::factory()->create([
            'role' => 'superadmin',
        ]);

        $this->actingAs($superadmin)->get(route('guru.dashboard'))->assertStatus(403);
    }

    public function test_unauthenticated_user_cannot_access_protected_dashboards(): void
    {
        $this->get(route('superadmin.dashboard'))->assertRedirect('/login');
        $this->get(route('guru.dashboard'))->assertRedirect('/login');
        $this->get(route('parent.dashboard'))->assertRedirect('/login');
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/login');
    }
}
