<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginService {
    
    public function execute(array $data): array{
        if(!Auth::attempt($data)){
            throw ValidationException::withMessages([
                'email' => ['Email atau password salahj.']
            ]);
        }

        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token
        ];
    }
}