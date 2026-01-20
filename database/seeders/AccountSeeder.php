<?php

namespace Database\Seeders;

use App\Models\Account;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Account::factory()->create([
            'member_number' => 'M540001005464',
            'name' => 'আজম আলী',
            'p_address' => 'জুম্মা পাড়া, রংপুর-৫৪০০, রংপুর সদর, রংপুর',
        ]);
    }
}
