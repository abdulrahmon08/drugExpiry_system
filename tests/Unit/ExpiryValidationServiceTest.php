<?php

namespace Tests\Unit;

use App\Models\Drug;
use App\Models\Alert;
use App\Models\User;
use App\Models\DrugCategory;
use App\Services\ExpiryValidationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class ExpiryValidationServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $service;
    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ExpiryValidationService();
        $this->user = User::factory()->create();
    }

    public function test_validate_expired_drug(): void
    {
        $drug = Drug::factory()->create([
            'user_id' => $this->user->id,
            'expiry_date' => Carbon::now()->subDays(10),
            'status' => 'active',
        ]);

        $this->service->validateDrug($drug);

        $drug->refresh();
        $this->assertEquals('expired', $drug->status);
        $this->assertTrue($drug->isExpired());

        $alert = Alert::where('drug_id', $drug->id)
            ->where('alert_type', 'expired')
            ->where('status', 'active')
            ->first();

        $this->assertNotNull($alert);
        $this->assertStringContainsString('expired', strtolower($alert->alert_message));
    }

    public function test_validate_near_expiry_drug(): void
    {
        $drug = Drug::factory()->create([
            'user_id' => $this->user->id,
            'expiry_date' => Carbon::now()->addDays(15),
            'status' => 'active',
        ]);

        $this->service->validateDrug($drug);

        $drug->refresh();
        $this->assertEquals('near_expiry', $drug->status);
        $this->assertTrue($drug->isNearExpiry());

        $alert = Alert::where('drug_id', $drug->id)
            ->where('alert_type', 'near_expiry')
            ->where('status', 'active')
            ->first();

        $this->assertNotNull($alert);
    }

    public function test_validate_active_drug(): void
    {
        $drug = Drug::factory()->create([
            'user_id' => $this->user->id,
            'expiry_date' => Carbon::now()->addDays(60),
            'status' => 'active',
        ]);

        $this->service->validateDrug($drug);

        $drug->refresh();
        $this->assertEquals('active', $drug->status);
        $this->assertFalse($drug->isExpired());
        $this->assertFalse($drug->isNearExpiry());
    }

    public function test_validate_all_drugs(): void
    {
        Drug::factory()->count(5)->create([
            'user_id' => $this->user->id,
            'expiry_date' => Carbon::now()->subDays(5),
        ]);

        Drug::factory()->count(3)->create([
            'user_id' => $this->user->id,
            'expiry_date' => Carbon::now()->addDays(20),
        ]);

        $this->service->validateAllDrugs();

        $expiredCount = Drug::where('status', 'expired')->count();
        $nearExpiryCount = Drug::where('status', 'near_expiry')->count();

        $this->assertEquals(5, $expiredCount);
        $this->assertEquals(3, $nearExpiryCount);
    }

    public function test_resolve_alert_when_drug_becomes_active(): void
    {
        $drug = Drug::factory()->create([
            'user_id' => $this->user->id,
            'expiry_date' => Carbon::now()->subDays(10),
            'status' => 'expired',
        ]);

        // Create an active alert
        Alert::create([
            'alert_type' => 'expired',
            'alert_message' => 'Test alert',
            'drug_id' => $drug->id,
            'status' => 'active',
        ]);

        // Update drug to future date
        $drug->update(['expiry_date' => Carbon::now()->addDays(60)]);
        $this->service->validateDrug($drug);

        $alert = Alert::where('drug_id', $drug->id)->first();
        $this->assertEquals('resolved', $alert->status);
        $this->assertNotNull($alert->resolved_at);
    }
}
