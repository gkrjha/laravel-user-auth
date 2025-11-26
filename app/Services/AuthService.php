<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function register(array $data)
    {
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password']
        ]);
        $token = $user->createToken('api-token')->plainTextToken;
        return compact('user', 'token');
    }

    public function login(array $data)
    {
        $user = User::where('email', $data['email'])->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'email' => ['email are incorrect.'],
            ]);
        }
        
        if (!Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'password' => ['password are incorrect.'],
            ]);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return compact('user', 'token');
    }
}