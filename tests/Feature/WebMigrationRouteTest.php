<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class WebMigrationRouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_migration_tool_is_disabled_unless_explicitly_enabled(): void
    {
        config(['deployment.web_migrations_enabled' => false]);

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('admin.migrations.form'))
            ->assertNotFound();
    }

    public function test_admin_with_migration_token_can_run_migrations(): void
    {
        $token = str_repeat('deploy-token-', 4);
        config([
            'deployment.web_migrations_enabled' => true,
            'deployment.web_migration_token' => $token,
        ]);

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get(route('admin.migrations.form'))
            ->assertOk()
            ->assertSee('Run database migrations');

        $this->post(route('admin.migrations.run'), [
            'migration_token' => str_repeat('x', 32),
        ])->assertForbidden();

        Artisan::shouldReceive('call')
            ->once()
            ->with('migrate', ['--force' => true])
            ->andReturn(0);
        Artisan::shouldReceive('output')
            ->once()
            ->andReturn('Nothing to migrate.');

        $this->post(route('admin.migrations.run'), [
            'migration_token' => $token,
        ])
            ->assertOk()
            ->assertSee('Migrations completed successfully.')
            ->assertSee('Nothing to migrate.');
    }

    public function test_non_admin_users_cannot_access_the_web_migration_tool(): void
    {
        config(['deployment.web_migrations_enabled' => true]);

        $this->actingAs(User::factory()->create(['role' => 'employer']))
            ->get(route('admin.migrations.form'))
            ->assertForbidden();
    }
}
