<?php

namespace Tests\Feature;

use App\Models\Drug;
use App\Models\User;
use App\Models\DrugCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;
use Carbon\Carbon;

class DrugControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $category;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create permissions
        Permission::create(['name' => 'view drugs']);
        Permission::create(['name' => 'create drugs']);
        Permission::create(['name' => 'edit drugs']);
        Permission::create(['name' => 'delete drugs']);

        // Create role and assign permissions
        $role = Role::create(['name' => 'pharmacist']);
        $role->givePermissionTo(['view drugs', 'create drugs', 'edit drugs', 'delete drugs']);

        $this->user = User::factory()->create();
        $this->user->assignRole('pharmacist');

        $this->category = DrugCategory::factory()->create();
    }

    public function test_authenticated_user_can_view_drugs_index(): void
    {
        $response = $this->actingAs($this->user)->get(route('drugs.index'));

        $response->assertStatus(200);
        $response->assertViewIs('drugs.index');
    }

    public function test_authenticated_user_can_create_drug(): void
    {
        $response = $this->actingAs($this->user)->get(route('drugs.create'));

        $response->assertStatus(200);
        $response->assertViewIs('drugs.create');
    }

    public function test_authenticated_user_can_store_drug(): void
    {
        $drugData = [
            'drug_name' => 'Test Drug',
            'batch_number' => 'BATCH001',
            'quantity' => 100,
            'expiry_date' => Carbon::now()->addMonths(6)->format('Y-m-d'),
            'supplier' => 'Test Supplier',
            'drug_category_id' => $this->category->id,
        ];

        $response = $this->actingAs($this->user)->post(route('drugs.store'), $drugData);

        $response->assertRedirect(route('drugs.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('drugs', [
            'drug_name' => 'Test Drug',
            'batch_number' => 'BATCH001',
        ]);
    }

    public function test_authenticated_user_can_view_drug(): void
    {
        $drug = Drug::factory()->create([
            'user_id' => $this->user->id,
            'drug_category_id' => $this->category->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('drugs.show', $drug));

        $response->assertStatus(200);
        $response->assertViewIs('drugs.show');
        $response->assertViewHas('drug');
    }

    public function test_authenticated_user_can_edit_drug(): void
    {
        $drug = Drug::factory()->create([
            'user_id' => $this->user->id,
            'drug_category_id' => $this->category->id,
        ]);

        $response = $this->actingAs($this->user)->get(route('drugs.edit', $drug));

        $response->assertStatus(200);
        $response->assertViewIs('drugs.edit');
    }

    public function test_authenticated_user_can_update_drug(): void
    {
        $drug = Drug::factory()->create([
            'user_id' => $this->user->id,
            'drug_category_id' => $this->category->id,
        ]);

        $updateData = [
            'drug_name' => 'Updated Drug Name',
            'batch_number' => $drug->batch_number,
            'quantity' => 150,
            'expiry_date' => Carbon::now()->addMonths(8)->format('Y-m-d'),
            'supplier' => 'Updated Supplier',
            'drug_category_id' => $this->category->id,
            'status' => 'active',
        ];

        $response = $this->actingAs($this->user)->put(route('drugs.update', $drug), $updateData);

        $response->assertRedirect(route('drugs.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('drugs', [
            'id' => $drug->id,
            'drug_name' => 'Updated Drug Name',
            'quantity' => 150,
        ]);
    }

    public function test_authenticated_user_can_delete_drug(): void
    {
        $drug = Drug::factory()->create([
            'user_id' => $this->user->id,
            'drug_category_id' => $this->category->id,
        ]);

        $response = $this->actingAs($this->user)->delete(route('drugs.destroy', $drug));

        $response->assertRedirect(route('drugs.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('drugs', ['id' => $drug->id]);
    }

    public function test_drug_validation_requires_all_fields(): void
    {
        $response = $this->actingAs($this->user)->post(route('drugs.store'), []);

        $response->assertSessionHasErrors(['drug_name', 'batch_number', 'quantity', 'expiry_date']);
    }

    public function test_drug_batch_number_must_be_unique(): void
    {
        Drug::factory()->create([
            'batch_number' => 'BATCH001',
            'user_id' => $this->user->id,
        ]);

        $drugData = [
            'drug_name' => 'Test Drug',
            'batch_number' => 'BATCH001',
            'quantity' => 100,
            'expiry_date' => Carbon::now()->addMonths(6)->format('Y-m-d'),
            'drug_category_id' => $this->category->id,
        ];

        $response = $this->actingAs($this->user)->post(route('drugs.store'), $drugData);

        $response->assertSessionHasErrors(['batch_number']);
    }

    public function test_unauthorized_user_cannot_access_drugs(): void
    {
        $unauthorizedUser = User::factory()->create();
        
        $response = $this->actingAs($unauthorizedUser)->get(route('drugs.index'));
        
        $response->assertForbidden();
    }
}
