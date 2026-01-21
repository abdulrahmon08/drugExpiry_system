<?php

namespace Database\Seeders;

use App\Models\DrugCategory;
use Illuminate\Database\Seeder;

class DrugCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Antimalarials',
                'description' => 'Drugs used for the treatment and prevention of malaria, commonly used in Nigeria.',
            ],
            [
                'name' => 'Antibiotics',
                'description' => 'Antibacterial medications for treating bacterial infections.',
            ],
            [
                'name' => 'Analgesics',
                'description' => 'Pain relief medications including paracetamol and ibuprofen.',
            ],
            [
                'name' => 'Antipyretics',
                'description' => 'Fever-reducing medications.',
            ],
            [
                'name' => 'Antacids',
                'description' => 'Medications for treating acid reflux and stomach ulcers.',
            ],
            [
                'name' => 'Antihypertensives',
                'description' => 'Blood pressure medications.',
            ],
            [
                'name' => 'Antidiabetics',
                'description' => 'Medications for managing diabetes.',
            ],
            [
                'name' => 'Vitamins & Supplements',
                'description' => 'Nutritional supplements and vitamins.',
            ],
            [
                'name' => 'Cough & Cold',
                'description' => 'Medications for treating cough, cold, and flu symptoms.',
            ],
            [
                'name' => 'Antifungals',
                'description' => 'Medications for treating fungal infections.',
            ],
            [
                'name' => 'Antivirals',
                'description' => 'Medications for treating viral infections.',
            ],
            [
                'name' => 'Anthelmintics',
                'description' => 'Medications for treating worm infections.',
            ],
        ];

        foreach ($categories as $category) {
            DrugCategory::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }

        $this->command->info('Drug categories seeded successfully!');
    }
}

