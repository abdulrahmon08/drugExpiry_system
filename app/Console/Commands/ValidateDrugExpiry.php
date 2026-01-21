<?php

namespace App\Console\Commands;

use App\Services\ExpiryValidationService;
use Illuminate\Console\Command;

class ValidateDrugExpiry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'drugs:validate-expiry 
                            {--all : Validate all drugs}
                            {--near-expiry : Validate only near expiry drugs}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Validate drug expiry dates and generate alerts';

    /**
     * Execute the console command.
     */
    public function handle(ExpiryValidationService $service): int
    {
        $this->info('Starting drug expiry validation...');

        if ($this->option('all')) {
            $results = $service->validateAllDrugs();
            
            $this->info("Validation complete!");
            $this->line("Total drugs checked: {$results['total_checked']}");
            $this->line("Expired drugs found: {$results['expired']}");
            $this->line("Near expiry drugs found: {$results['near_expiry']}");
            $this->line("Status changes: {$results['status_changed']}");
            $this->line("Alerts created: {$results['alerts_created']}");
        } elseif ($this->option('near-expiry')) {
            $results = $service->validateNearExpiryDrugs();
            
            $this->info("Near expiry validation complete!");
            $this->line("Drugs checked: {$results['total_checked']}");
            $this->line("Alerts created: {$results['alerts_created']}");
        } else {
            // Default: validate all drugs
            $results = $service->validateAllDrugs();
            
            $this->info("Validation complete!");
            $this->line("Total drugs checked: {$results['total_checked']}");
            $this->line("Expired drugs: {$results['expired']}");
            $this->line("Near expiry drugs: {$results['near_expiry']}");
            $this->line("Status changes: {$results['status_changed']}");
            $this->line("Alerts created: {$results['alerts_created']}");
        }

        $this->newLine();
        $this->info('Drug expiry validation completed successfully!');

        return Command::SUCCESS;
    }
}
