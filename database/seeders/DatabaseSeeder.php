<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $defaultPassword = 'admin12345';

        $users = [
            ['name' => 'Admin', 'username' => 'admin'],
            ['name' => 'CRM', 'username' => 'crm'],
            ['name' => 'Keuangan', 'username' => 'keuangan'],
            ['name' => 'Legal', 'username' => 'legal'],
            ['name' => 'Lapangan', 'username' => 'lapangan'],
            ['name' => 'Owner', 'username' => 'owner'],
        ];

        foreach ($users as $user) {
            User::query()->updateOrCreate([
                'username' => $user['username'],
            ], [
                'name' => $user['name'],
                'password' => $defaultPassword,
            ]);
        }

        $this->call(DataAdminSeeder::class);
        $this->call(DataCrmSeeder::class);
        $this->call(DataKeuanganSeeder::class);
        $this->call(DataLegalSeeder::class);
        $this->call(DataLapanganSeeder::class);
    }
}
