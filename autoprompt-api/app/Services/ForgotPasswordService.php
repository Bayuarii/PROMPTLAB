<?php

namespace App\Services;

use Illuminate\Support\Facades\Password;

class ForgotPasswordService{
    public function execute(string $email):string{
        return Password::sendResetLink([
            'email' => $email
        ]);
    }
}