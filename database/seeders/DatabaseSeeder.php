<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */


    public function run(): void
    {
        // Only create admin if it doesn't exist
        $adminExists = User::where('email', 'ADM_mugni@gmail.com')->exists();
        if (!$adminExists) {
            User::create([
                'name' => 'ADM_mugni',
                'email' => 'ADM_mugni@gmail.com',
                'password' => Hash::make('ADM_mugni123'),
                'is_admin' => true
            ]);
        }

        // Create regular users only if we don't have enough
        $userCount = User::count();
        if ($userCount < 11) {
            User::factory(11 - $userCount)->create();
        }

        // Seed demo attendance data with realistic patterns
        $this->call(DemoAttendanceSeeder::class);


        // Seed transactions (gaji untuk user)
        $users = User::where('is_admin', false)->get();
        foreach ($users as $user) {
            // Create 2-4 completed salary transactions for each user
            \App\Models\Transaction::factory(rand(2, 4))->create([
                'user_id' => $user->id,
                'status' => 'completed',
                'description' => 'Pembayaran Gaji Bulan ' . now()->subMonths(rand(1, 6))->format('F Y'),
                'payment_date' => now()->subMonths(rand(1, 6))->format('Y-m-d'),
            ]);
        }

        // Create some pending transactions for testing
        \App\Models\Transaction::factory(5)->create([
            'status' => 'pending',
            'description' => 'Gaji Pending',
        ]);
    }
}
