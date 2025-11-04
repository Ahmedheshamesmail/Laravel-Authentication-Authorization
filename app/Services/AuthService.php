<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Exception;

class AuthService
{
    public function login(array $data): bool
    {
        return Auth::attempt([
            'email' => $data['email'],
            'password' => $data['password']
        ]);
    }

    public function register(array $data)
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
            Auth::login($user);
            return $user;
    }

    public function changePassword(array $data): bool
    {
        $user =User::find(Auth::id());
        if(!Hash::check($data['current_password'], $user->password)){
            return false;
        }
        $user->update([
            'password' => Hash::make($data['new_password']),
        ]);
        return true;
    }
}
