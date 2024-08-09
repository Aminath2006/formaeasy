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
            'personnel_id'  => 1,
            'etudiant_id'   => 0,
            'is_active'      => 1,
            'password'      => Hash::make("admin"),
            'created_at'    => Carbon::now(),
            'updated_at'    => Carbon::now(),
        ]);
        DB::table('customizes')->insert([
            'login_background'         => "admin@gmail.com",
            'appName'          => "HougniLab",
            'logo'  => "HougniLab",

        ]);
        DB::table('personnels')->insert([
            'nom' => 'John',
            'prenom' => 'Doe',
            'sexe' => 'M',
            'phone' => '56565656',
            'adresse' => 'Joe',
            'photo' => '1719853823.png',
            'created_at'    => Carbon::now(),
            'updated_at'    => Carbon::now(),
        ]);

        DB::table('role_user')->insert([
            'user_id' => 1,
            'role_id' => 1,
        ]);
        DB::table('role_user')->insert([
            'user_id' => 2,
            'role_id' => 3,
        ]);
    }
}
