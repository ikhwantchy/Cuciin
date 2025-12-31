<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Customer;

class SyncCustomerRecords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'customers:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync customer records for users with customer role';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Syncing customer records...');
        
        // Get all users with customer role who don't have customer records
        $usersWithoutCustomer = User::where('role', 'customer')
            ->whereDoesntHave('customer')
            ->get();
        
        if ($usersWithoutCustomer->isEmpty()) {
            $this->info('All customer users already have customer records.');
            return 0;
        }
        
        $count = 0;
        foreach ($usersWithoutCustomer as $user) {
            // Generate customer code
            $lastCustomer = Customer::orderBy('id', 'desc')->first();
            $nextNumber = $lastCustomer ? (intval(substr($lastCustomer->customer_code, 4)) + 1) : 1;
            $customerCode = 'CRM-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            
            // Create customer record
            Customer::create([
                'user_id' => $user->id,
                'customer_code' => $customerCode,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? '',
                'address' => $user->address ?? '',
                'status' => 'active',
                'loyalty_points' => 0,
            ]);
            
            $count++;
            $this->info("Created customer record for: {$user->name} ({$user->email})");
        }
        
        $this->info("Successfully created {$count} customer record(s).");
        return 0;
    }
}
