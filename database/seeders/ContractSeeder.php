<?php

namespace Database\Seeders;

use App\Models\Contract;
use App\Models\User;
use Illuminate\Database\Seeder;

class ContractSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'test@example.com')->first();

        if (!$user) {
            $user = User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }

        Contract::create([
            'user_id' => $user->id,
            'title' => 'Factory HVAC Installation',
            'description' => 'Installation of HVAC system in the main factory floor.',
            'amount' => 45000.00,
            'status' => 'active',
            'start_date' => now(),
            'end_date' => now()->addMonths(3),
        ]);

        Contract::create([
            'user_id' => $user->id,
            'title' => 'Warehouse Racking Setup',
            'description' => 'Setup of racking system in the warehouse.',
            'amount' => 12500.00,
            'status' => 'completed',
            'start_date' => now()->subMonths(3),
            'end_date' => now()->subMonth(),
        ]);

        Contract::create([
            'user_id' => $user->id,
            'title' => 'Draft Contract Example',
            'description' => 'Draft contract for future work.',
            'amount' => 5000.00,
            'status' => 'draft',
            'start_date' => null,
            'end_date' => null,
        ]);
    }
}
