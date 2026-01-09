<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // add 3 users
        for ($i = 1; $i <= 3; $i++) {
            User::create([
                'username' => "user$i",
                'email' => "user$i@example.com",
                'password' => bcrypt('12345678'),
                'email_verified_at' => Carbon::now(),
                'active' => true
            ]);
        }
    }
}
