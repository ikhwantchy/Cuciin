<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Customer;

return new class extends Migration
{
    public function up()
    {
        // Generate customer codes for existing customers without codes
        $customersWithoutCode = Customer::whereNull('customer_code')
            ->orWhere('customer_code', '')
            ->get();
        
        $prefix = 'CIIN1712';
        $lastCustomer = Customer::where('customer_code', 'LIKE', $prefix . '-%')
            ->orderBy('id', 'desc')
            ->first();
        
        if ($lastCustomer && $lastCustomer->customer_code) {
            $parts = explode('-', $lastCustomer->customer_code);
            $nextNumber = (int) end($parts) + 1;
        } else {
            $nextNumber = 185;
        }
        
        foreach ($customersWithoutCode as $customer) {
            $customer->customer_code = $prefix . '-' . $nextNumber;
            $customer->save();
            $nextNumber++;
        }
    }

    public function down()
    {
        // No rollback needed
    }
};
