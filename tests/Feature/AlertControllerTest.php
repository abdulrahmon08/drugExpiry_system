<?php

namespace Tests\Feature;

use App\Models\Alert;
use App\Models\Drug;
use App\Models\User;
use App\Models\DrugCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;
use Carbon\Carbon;

class AlertControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $drug;
    protected $category;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create permissions
        Permission::create(['name' => 'view alerts']);
        Permission::create(['name' => 'resolve alerts']);
        Permission::create(['name' => 'dismiss alerts']);

        // Create role and assign permissions
        $role = Role::create(['name' => 'pharmacist']);
        $role->givePermissionTo(['view alerts', 'resolve alerts', 'dismiss alerts']);

        $this->user = User::factory()->create();
        $this->user->assignRole('pharmacist');

        $this->category = DrugCategory::factory()->create();
        
        $this->drug = Drug::factory()->create([
            'user_id' => $this->user->id,
            'drug_category_id' => $this->category->id,
            'expiry_date' => Carbon::now()->subDays(5),
        ]);
    }

    public function test_authenticated_user_can_view_alerts(): void
    {
        Alert::factory()->create([
            'drug_id' => $this->drug->id,
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->user)->get(route('alerts.index'));

        $response->assertStatus(200);
        $response->assertViewIs('alerts.index');
    }

    public function test_authenticated_user_can_view_alert(): void
    {
        $alert = Alert::factory()->create([
            'drug_id' => $this->drug->id,
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->user)->get(route('alerts.show', $alert));

        $response->assertStatus(200);
        $response->assertViewIs('alerts.show');
        $response->assertViewHas('alert');
    }

    public function test_authenticated_user_can_resolve_alert(): void
    {
        $alert = Alert::factory()->create([
            'drug_id' => $this->drug->id,
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->user)->post(route('alerts.resolve', $alert));

        $response->assertRedirect(route('alerts.index'));
        $response->assertSessionHas('success');
        
        $alert->refresh();
        $this->assertEquals('resolved', $alert->status);
        $this->assertNotNull($alert->resolved_at);
        $this->assertEquals($this->user->id, $alert->user_id);
    }

    public function test_authenticated_user_can_dismiss_alert(): void
    {
        $alert = Alert::factory()->create([
            'drug_id' => $this->drug->id,
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->user)->post(route('alerts.dismiss', $alert));

        $response->assertRedirect(route('alerts.index'));
        $response->assertSessionHas('success');
        
        $alert->refresh();
        $this->assertEquals('dismissed', $alert->status);
        $this->assertNotNull($alert->resolved_at);
    }

    public function test_unauthorized_user_cannot_access_alerts(): void
    {
        $unauthorizedUser = User::factory()->create();
        // User has no permissions, so should be forbidden
        $response = $this->actingAs($unauthorizedUser)->get('/alerts');
        $response->assertForbidden();
    }
}
