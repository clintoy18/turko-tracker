<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       
        User::create([
        'name' => 'Lender One',
        'email' => 'lender@example.com',
        'password' => Hash::make('password'),
        'role' => 'lender',
    ]);

    User::create([
        'name' => 'Borrower One',
        'email' => 'borrower@example.com',
        'password' => Hash::make('password'),
        'role' => 'borrower',
    ]);
    }
}
