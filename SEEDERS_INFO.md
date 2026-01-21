# Database Seeders Information

## Overview
All seeders have been created with Nigerian drug data. The seeders populate the database with realistic Nigerian pharmaceutical products, categories, users, and automatically generate alerts for expired/near-expiry drugs.

## Seeders Created

### 1. DrugCategorySeeder
Creates 12 drug categories commonly used in Nigeria:
- Antimalarials
- Antibiotics
- Analgesics
- Antipyretics
- Antacids
- Antihypertensives
- Antidiabetics
- Vitamins & Supplements
- Cough & Cold
- Antifungals
- Antivirals
- Anthelmintics

### 2. DrugSeeder
Creates 36 Nigerian drugs with realistic data including:
- **Antimalarials**: Artemether-Lumefantrine (Coartem), Artesunate-Amodiaquine, Quinine Sulphate, Chloroquine Phosphate
- **Antibiotics**: Amoxicillin, Ampiclox, Ciprofloxacin, Metronidazole (Flagyl), Erythromycin, Azithromycin, Tetracycline
- **Analgesics**: Paracetamol, Ibuprofen, Diclofenac, Aspirin
- **Antacids**: Omeprazole, Ranitidine, Antacid Suspension
- **Antihypertensives**: Amlodipine, Losartan, Hydrochlorothiazide
- **Antidiabetics**: Metformin, Glibenclamide
- **Vitamins**: Multivitamin, Vitamin C, Folic Acid, Iron Supplements
- **Cough & Cold**: Cough Syrup, Pseudoephedrine
- **Antifungals**: Fluconazole, Clotrimazole
- **Antivirals**: Acyclovir
- **Anthelmintics**: Albendazole, Mebendazole

**Features:**
- Includes expired drugs (1)
- Includes near-expiry drugs (2)
- Includes active drugs (33)
- Realistic Nigerian suppliers (Emzor, Fidson, May & Baker, etc.)
- Nigerian Naira pricing
- Automatic expiry validation and alert generation

### 3. UserSeeder
Creates 6 users with Nigerian names:
- **Admin**: Dr. Adebayo Ogunleye
- **Pharmacists**: Chidinma Okoro, Emeka Nwankwo
- **Staff**: Amina Ibrahim, Tunde Adeyemi, Blessing Okafor

All users have password: `password`

### 4. RolesAndPermissionsSeeder (Updated)
- Uses `firstOrCreate` to prevent duplicate errors
- Creates all roles and permissions
- Creates default admin user

## Running Seeders

### Run All Seeders
```bash
php artisan db:seed
```

### Run Individual Seeders
```bash
php artisan db:seed --class=DrugCategorySeeder
php artisan db:seed --class=DrugSeeder
php artisan db:seed --class=UserSeeder
php artisan db:seed --class=RolesAndPermissionsSeeder
```

### Fresh Migration with Seeders
```bash
php artisan migrate:fresh --seed
```

## Data Summary

After seeding, you'll have:
- **12** Drug Categories
- **36** Nigerian Drugs
- **6** Users (1 admin, 2 pharmacists, 3 staff)
- **Alerts** automatically generated for expired/near-expiry drugs

## Nigerian Drug Suppliers Included

- Emzor Pharmaceuticals
- Fidson Healthcare
- May & Baker Nigeria
- GlaxoSmithKline Nigeria
- Novartis Nigeria Ltd
- Sanofi Nigeria
- Pfizer Nigeria
- Bayer Nigeria
- AstraZeneca Nigeria
- Merck Nigeria
- Janssen Nigeria

## Notes

- All drugs use realistic Nigerian drug names
- Prices are in Nigerian Naira (₦)
- Expiry dates are varied (some expired, some near expiry, most active)
- Automatic alert generation runs after drug seeding
- Batch numbers follow Nigerian pharmaceutical conventions

