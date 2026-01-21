<?php

namespace Database\Seeders;

use App\Models\Drug;
use App\Models\DrugCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DrugSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get categories
        $antimalarials = DrugCategory::where('name', 'Antimalarials')->first();
        $antibiotics = DrugCategory::where('name', 'Antibiotics')->first();
        $analgesics = DrugCategory::where('name', 'Analgesics')->first();
        $antipyretics = DrugCategory::where('name', 'Antipyretics')->first();
        $antacids = DrugCategory::where('name', 'Antacids')->first();
        $antihypertensives = DrugCategory::where('name', 'Antihypertensives')->first();
        $antidiabetics = DrugCategory::where('name', 'Antidiabetics')->first();
        $vitamins = DrugCategory::where('name', 'Vitamins & Supplements')->first();
        $coughCold = DrugCategory::where('name', 'Cough & Cold')->first();
        $antifungals = DrugCategory::where('name', 'Antifungals')->first();
        $antivirals = DrugCategory::where('name', 'Antivirals')->first();
        $anthelmintics = DrugCategory::where('name', 'Anthelmintics')->first();

        // Get a user (admin or first user)
        $user = User::first() ?? User::factory()->create();

        $drugs = [
            // Antimalarials - Very common in Nigeria
            [
                'drug_name' => 'Artemether-Lumefantrine (Coartem)',
                'batch_number' => 'ALM-2024-001',
                'quantity' => 500,
                'expiry_date' => Carbon::now()->addMonths(18),
                'unit_price' => 2500.00,
                'supplier' => 'Novartis Nigeria Ltd',
                'location' => 'Main Pharmacy - Shelf A1',
                'drug_category_id' => $antimalarials?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Artemether-Lumefantrine (Coartem)',
                'batch_number' => 'ALM-2024-002',
                'quantity' => 300,
                'expiry_date' => Carbon::now()->addMonths(12),
                'unit_price' => 2500.00,
                'supplier' => 'Novartis Nigeria Ltd',
                'location' => 'Main Pharmacy - Shelf A1',
                'drug_category_id' => $antimalarials?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Artesunate-Amodiaquine',
                'batch_number' => 'ASA-2024-001',
                'quantity' => 400,
                'expiry_date' => Carbon::now()->addMonths(20),
                'unit_price' => 1800.00,
                'supplier' => 'Sanofi Nigeria',
                'location' => 'Main Pharmacy - Shelf A2',
                'drug_category_id' => $antimalarials?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Quinine Sulphate',
                'batch_number' => 'QNS-2024-001',
                'quantity' => 200,
                'expiry_date' => Carbon::now()->addMonths(15),
                'unit_price' => 1200.00,
                'supplier' => 'Emzor Pharmaceuticals',
                'location' => 'Main Pharmacy - Shelf A3',
                'drug_category_id' => $antimalarials?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Chloroquine Phosphate',
                'batch_number' => 'CLP-2024-001',
                'quantity' => 150,
                'expiry_date' => Carbon::now()->addDays(25), // Near expiry
                'unit_price' => 800.00,
                'supplier' => 'May & Baker Nigeria',
                'location' => 'Main Pharmacy - Shelf A4',
                'drug_category_id' => $antimalarials?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],

            // Antibiotics
            [
                'drug_name' => 'Amoxicillin 500mg',
                'batch_number' => 'AMX-2024-001',
                'quantity' => 1000,
                'expiry_date' => Carbon::now()->addMonths(24),
                'unit_price' => 1500.00,
                'supplier' => 'GlaxoSmithKline Nigeria',
                'location' => 'Main Pharmacy - Shelf B1',
                'drug_category_id' => $antibiotics?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Ampicillin-Cloxacillin (Ampiclox)',
                'batch_number' => 'AMP-2024-001',
                'quantity' => 800,
                'expiry_date' => Carbon::now()->addMonths(18),
                'unit_price' => 2000.00,
                'supplier' => 'Emzor Pharmaceuticals',
                'location' => 'Main Pharmacy - Shelf B2',
                'drug_category_id' => $antibiotics?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Ciprofloxacin 500mg',
                'batch_number' => 'CIP-2024-001',
                'quantity' => 600,
                'expiry_date' => Carbon::now()->addMonths(22),
                'unit_price' => 2200.00,
                'supplier' => 'Bayer Nigeria',
                'location' => 'Main Pharmacy - Shelf B3',
                'drug_category_id' => $antibiotics?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Metronidazole (Flagyl) 400mg',
                'batch_number' => 'MET-2024-001',
                'quantity' => 750,
                'expiry_date' => Carbon::now()->addMonths(20),
                'unit_price' => 1800.00,
                'supplier' => 'Sanofi Nigeria',
                'location' => 'Main Pharmacy - Shelf B4',
                'drug_category_id' => $antibiotics?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Erythromycin 250mg',
                'batch_number' => 'ERY-2024-001',
                'quantity' => 500,
                'expiry_date' => Carbon::now()->addMonths(16),
                'unit_price' => 1600.00,
                'supplier' => 'Pfizer Nigeria',
                'location' => 'Main Pharmacy - Shelf B5',
                'drug_category_id' => $antibiotics?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Azithromycin 500mg',
                'batch_number' => 'AZI-2024-001',
                'quantity' => 400,
                'expiry_date' => Carbon::now()->addDays(20), // Near expiry
                'unit_price' => 3500.00,
                'supplier' => 'Pfizer Nigeria',
                'location' => 'Main Pharmacy - Shelf B6',
                'drug_category_id' => $antibiotics?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Tetracycline 250mg',
                'batch_number' => 'TET-2023-001',
                'quantity' => 200,
                'expiry_date' => Carbon::now()->subDays(15), // Expired
                'unit_price' => 1200.00,
                'supplier' => 'May & Baker Nigeria',
                'location' => 'Main Pharmacy - Shelf B7',
                'drug_category_id' => $antibiotics?->id,
                'user_id' => $user->id,
                'status' => 'expired',
            ],

            // Analgesics & Antipyretics
            [
                'drug_name' => 'Paracetamol 500mg',
                'batch_number' => 'PAR-2024-001',
                'quantity' => 2000,
                'expiry_date' => Carbon::now()->addMonths(30),
                'unit_price' => 200.00,
                'supplier' => 'Emzor Pharmaceuticals',
                'location' => 'Main Pharmacy - Shelf C1',
                'drug_category_id' => $analgesics?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Paracetamol 500mg',
                'batch_number' => 'PAR-2024-002',
                'quantity' => 1500,
                'expiry_date' => Carbon::now()->addMonths(28),
                'unit_price' => 200.00,
                'supplier' => 'Fidson Healthcare',
                'location' => 'Main Pharmacy - Shelf C1',
                'drug_category_id' => $analgesics?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Ibuprofen 400mg',
                'batch_number' => 'IBU-2024-001',
                'quantity' => 1200,
                'expiry_date' => Carbon::now()->addMonths(24),
                'unit_price' => 500.00,
                'supplier' => 'GlaxoSmithKline Nigeria',
                'location' => 'Main Pharmacy - Shelf C2',
                'drug_category_id' => $analgesics?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Diclofenac 50mg',
                'batch_number' => 'DIC-2024-001',
                'quantity' => 800,
                'expiry_date' => Carbon::now()->addMonths(20),
                'unit_price' => 600.00,
                'supplier' => 'Novartis Nigeria Ltd',
                'location' => 'Main Pharmacy - Shelf C3',
                'drug_category_id' => $analgesics?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Aspirin 100mg',
                'batch_number' => 'ASP-2024-001',
                'quantity' => 1000,
                'expiry_date' => Carbon::now()->addMonths(26),
                'unit_price' => 300.00,
                'supplier' => 'Bayer Nigeria',
                'location' => 'Main Pharmacy - Shelf C4',
                'drug_category_id' => $analgesics?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],

            // Antacids
            [
                'drug_name' => 'Omeprazole 20mg',
                'batch_number' => 'OME-2024-001',
                'quantity' => 600,
                'expiry_date' => Carbon::now()->addMonths(22),
                'unit_price' => 800.00,
                'supplier' => 'AstraZeneca Nigeria',
                'location' => 'Main Pharmacy - Shelf D1',
                'drug_category_id' => $antacids?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Ranitidine 150mg',
                'batch_number' => 'RAN-2024-001',
                'quantity' => 500,
                'expiry_date' => Carbon::now()->addMonths(18),
                'unit_price' => 600.00,
                'supplier' => 'GlaxoSmithKline Nigeria',
                'location' => 'Main Pharmacy - Shelf D2',
                'drug_category_id' => $antacids?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Antacid Suspension',
                'batch_number' => 'ANT-2024-001',
                'quantity' => 300,
                'expiry_date' => Carbon::now()->addMonths(16),
                'unit_price' => 1200.00,
                'supplier' => 'Emzor Pharmaceuticals',
                'location' => 'Main Pharmacy - Shelf D3',
                'drug_category_id' => $antacids?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],

            // Antihypertensives
            [
                'drug_name' => 'Amlodipine 5mg',
                'batch_number' => 'AML-2024-001',
                'quantity' => 400,
                'expiry_date' => Carbon::now()->addMonths(24),
                'unit_price' => 1000.00,
                'supplier' => 'Pfizer Nigeria',
                'location' => 'Main Pharmacy - Shelf E1',
                'drug_category_id' => $antihypertensives?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Losartan 50mg',
                'batch_number' => 'LOS-2024-001',
                'quantity' => 350,
                'expiry_date' => Carbon::now()->addMonths(20),
                'unit_price' => 1200.00,
                'supplier' => 'Merck Nigeria',
                'location' => 'Main Pharmacy - Shelf E2',
                'drug_category_id' => $antihypertensives?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Hydrochlorothiazide 25mg',
                'batch_number' => 'HCT-2024-001',
                'quantity' => 300,
                'expiry_date' => Carbon::now()->addMonths(18),
                'unit_price' => 800.00,
                'supplier' => 'Novartis Nigeria Ltd',
                'location' => 'Main Pharmacy - Shelf E3',
                'drug_category_id' => $antihypertensives?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],

            // Antidiabetics
            [
                'drug_name' => 'Metformin 500mg',
                'batch_number' => 'MET-2024-002',
                'quantity' => 500,
                'expiry_date' => Carbon::now()->addMonths(22),
                'unit_price' => 900.00,
                'supplier' => 'Merck Nigeria',
                'location' => 'Main Pharmacy - Shelf F1',
                'drug_category_id' => $antidiabetics?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Glibenclamide 5mg',
                'batch_number' => 'GLI-2024-001',
                'quantity' => 400,
                'expiry_date' => Carbon::now()->addMonths(20),
                'unit_price' => 700.00,
                'supplier' => 'Sanofi Nigeria',
                'location' => 'Main Pharmacy - Shelf F2',
                'drug_category_id' => $antidiabetics?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],

            // Vitamins & Supplements
            [
                'drug_name' => 'Multivitamin Tablets',
                'batch_number' => 'MVT-2024-001',
                'quantity' => 1000,
                'expiry_date' => Carbon::now()->addMonths(30),
                'unit_price' => 1500.00,
                'supplier' => 'Emzor Pharmaceuticals',
                'location' => 'Main Pharmacy - Shelf G1',
                'drug_category_id' => $vitamins?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Vitamin C 1000mg',
                'batch_number' => 'VIT-C-2024-001',
                'quantity' => 800,
                'expiry_date' => Carbon::now()->addMonths(28),
                'unit_price' => 800.00,
                'supplier' => 'Fidson Healthcare',
                'location' => 'Main Pharmacy - Shelf G2',
                'drug_category_id' => $vitamins?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Folic Acid 5mg',
                'batch_number' => 'FOL-2024-001',
                'quantity' => 600,
                'expiry_date' => Carbon::now()->addMonths(24),
                'unit_price' => 500.00,
                'supplier' => 'May & Baker Nigeria',
                'location' => 'Main Pharmacy - Shelf G3',
                'drug_category_id' => $vitamins?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Iron Supplements',
                'batch_number' => 'IRN-2024-001',
                'quantity' => 500,
                'expiry_date' => Carbon::now()->addMonths(22),
                'unit_price' => 1000.00,
                'supplier' => 'GlaxoSmithKline Nigeria',
                'location' => 'Main Pharmacy - Shelf G4',
                'drug_category_id' => $vitamins?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],

            // Cough & Cold
            [
                'drug_name' => 'Cough Syrup (Expectorant)',
                'batch_number' => 'COU-2024-001',
                'quantity' => 400,
                'expiry_date' => Carbon::now()->addMonths(18),
                'unit_price' => 1500.00,
                'supplier' => 'Emzor Pharmaceuticals',
                'location' => 'Main Pharmacy - Shelf H1',
                'drug_category_id' => $coughCold?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Pseudoephedrine 60mg',
                'batch_number' => 'PSE-2024-001',
                'quantity' => 300,
                'expiry_date' => Carbon::now()->addMonths(16),
                'unit_price' => 800.00,
                'supplier' => 'GlaxoSmithKline Nigeria',
                'location' => 'Main Pharmacy - Shelf H2',
                'drug_category_id' => $coughCold?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],

            // Antifungals
            [
                'drug_name' => 'Fluconazole 150mg',
                'batch_number' => 'FLU-2024-001',
                'quantity' => 350,
                'expiry_date' => Carbon::now()->addMonths(20),
                'unit_price' => 2000.00,
                'supplier' => 'Pfizer Nigeria',
                'location' => 'Main Pharmacy - Shelf I1',
                'drug_category_id' => $antifungals?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Clotrimazole Cream',
                'batch_number' => 'CLO-2024-001',
                'quantity' => 250,
                'expiry_date' => Carbon::now()->addMonths(18),
                'unit_price' => 1200.00,
                'supplier' => 'Bayer Nigeria',
                'location' => 'Main Pharmacy - Shelf I2',
                'drug_category_id' => $antifungals?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],

            // Antivirals
            [
                'drug_name' => 'Acyclovir 200mg',
                'batch_number' => 'ACY-2024-001',
                'quantity' => 200,
                'expiry_date' => Carbon::now()->addMonths(22),
                'unit_price' => 2500.00,
                'supplier' => 'GlaxoSmithKline Nigeria',
                'location' => 'Main Pharmacy - Shelf J1',
                'drug_category_id' => $antivirals?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],

            // Anthelmintics
            [
                'drug_name' => 'Albendazole 400mg',
                'batch_number' => 'ALB-2024-001',
                'quantity' => 500,
                'expiry_date' => Carbon::now()->addMonths(24),
                'unit_price' => 1000.00,
                'supplier' => 'Emzor Pharmaceuticals',
                'location' => 'Main Pharmacy - Shelf K1',
                'drug_category_id' => $anthelmintics?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'drug_name' => 'Mebendazole 100mg',
                'batch_number' => 'MEB-2024-001',
                'quantity' => 400,
                'expiry_date' => Carbon::now()->addMonths(20),
                'unit_price' => 800.00,
                'supplier' => 'Janssen Nigeria',
                'location' => 'Main Pharmacy - Shelf K2',
                'drug_category_id' => $anthelmintics?->id,
                'user_id' => $user->id,
                'status' => 'active',
            ],
        ];

        foreach ($drugs as $drug) {
            $createdDrug = Drug::firstOrCreate(
                ['batch_number' => $drug['batch_number']],
                $drug
            );
        }

        // Validate all drugs to generate alerts for expired/near-expiry drugs
        $this->command->info('Validating drug expiry dates and generating alerts...');
        $validationService = app(\App\Services\ExpiryValidationService::class);
        $validationService->validateAllDrugs();

        $this->command->info('Nigerian drugs seeded successfully!');
        $this->command->info('Total drugs created: ' . count($drugs));
        
        // Show summary
        $expiredCount = Drug::where('status', 'expired')->count();
        $nearExpiryCount = Drug::where('status', 'near_expiry')->count();
        $activeCount = Drug::where('status', 'active')->count();
        
        $this->command->info("Drug Status Summary:");
        $this->command->info("  - Active: {$activeCount}");
        $this->command->info("  - Near Expiry: {$nearExpiryCount}");
        $this->command->info("  - Expired: {$expiredCount}");
    }
}

