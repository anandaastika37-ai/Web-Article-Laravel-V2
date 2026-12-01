<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
class userSeeder extends Seeder
{

    public function run(): void
    {
        User::insert([
            [
                'username' => 'ananda',
                'email' => 'anandaAstika@gmail.com',
                'password'   => Hash::make('erebbryhr24'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'astika',
                'email' => 'astikaWiguna@gmail.com',
                'password'   => Hash::make('wef4sdvewa'),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
