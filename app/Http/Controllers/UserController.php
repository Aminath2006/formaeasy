<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Personnel;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function toggleRole(Request $request, $userId)
    {
        $user = User::findOrFail($userId);
        $roleId = $request->input('role');
        $role = Role::findOrFail($roleId);

        if ($user->roles->contains($role)) {
            $user->roles()->detach($role);
            $exists = false;
        } else {
            $user->roles()->attach($role);
            $exists = true;
        }

        return response()->json([
            'exists' => $exists,
            'message' => $exists ? 'Rôle ajouté avec succès.' : 'Rôle retiré avec succès.'
        ]);
    }

//      public function addAccount(Personnel $personnel, Request $request)
//     {
//         $request->validate([
//             'email' => 'unique',
//         ]);

//         $password = $this->generateComplexPassword(10);
//         $user_data = [
//             'name' => $personnel->nom.' '. $personnel->prenom ,
//             'password' => bcrypt($password),
//         ];
//         User::create($user_data);

//     }

//    private function generateComplexPassword($length)
//     {
//         $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
//         $numbers = '0123456789';
//         $specialCharacters = '!@#$%^&*()-_=+<>?';

//         $allCharacters = $characters . $numbers . $specialCharacters;

//         $password = '';
//         $password .= $characters[random_int(0, strlen($characters) - 1)];
//         $password .= $numbers[random_int(0, strlen($numbers) - 1)];
//         $password .= $specialCharacters[random_int(0, strlen($specialCharacters) - 1)];

//         for ($i = 3; $i < $length; $i++) {
//             $password .= $allCharacters[random_int(0, strlen($allCharacters) - 1)];
//         }

//         return str_shuffle($password);
//     }


}
