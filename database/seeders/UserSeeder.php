<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'email'         => "admin@gmail.com",
            'name'          => "admin",
            'personnel_id'  => 0,
            'password'      => Hash::make("admin"),
            'created_at'    => Carbon::now(),
            'updated_at'    => Carbon::now(),
        ]);

        DB::table('customizes')->insert([
            'logo' =>  'logo.jpg',
            'login_background' => 'login_background.jpg',
        ]);
    }
}
