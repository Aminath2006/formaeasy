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
            'email'         => "superadmin@gmail.com",
            'name'          => "superAdmin",
            'personnel_id'  => 1,
            'etudiant_id'   => null,
            'is_active'      => 1,
            'password'      => Hash::make("admin"),
            'created_at'    => Carbon::now(),
            'updated_at'    => Carbon::now(),
        ]);
        DB::table('customizes')->insert([
            'login_background'         => "superadmin@gmail.com",
            'appName'          => "HougniLab",
            'logo'  => "HougniLab",

        ]);
        DB::table('personnels')->insert([
            'nom' => 'admin',
            'prenom' => 'admin',
            'sexe' => 'M',
            'phone' => '56565656',
            'adresse' => 'Joe',
            'photo' => 'avatar-user.png',
            'created_at'    => Carbon::now(),
            'updated_at'    => Carbon::now(),
        ]);

        DB::table('role_user')->insert([
            'user_id' => 1,
            'role_id' => 1,
        ]);
    }
}
