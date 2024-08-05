<?php

namespace App\Http\Controllers;

use App\Models\Personnel;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
     public function addAccount(Personnel $personnel, Request $request)
    {
        $request->validate([
            'email' => 'unique',
        ]);

        $password = $this->generateComplexPassword(10);
        $user_data = [
            'name' => $personnel->nom.' '. $personnel->prenom ,
            'password' => bcrypt($password),
        ];
        User::create($user_data);

    }

   private function generateComplexPassword($length)
    {
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numbers = '0123456789';
        $specialCharacters = '!@#$%^&*()-_=+<>?';

        $allCharacters = $characters . $numbers . $specialCharacters;

        $password = '';
        $password .= $characters[random_int(0, strlen($characters) - 1)];
        $password .= $numbers[random_int(0, strlen($numbers) - 1)];
        $password .= $specialCharacters[random_int(0, strlen($specialCharacters) - 1)];

        for ($i = 3; $i < $length; $i++) {
            $password .= $allCharacters[random_int(0, strlen($allCharacters) - 1)];
        }

        return str_shuffle($password);
    }


}
