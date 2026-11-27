<?php

namespace App\Services;

use Illuminate\Http\Request;

class LogoutService {
    public function execute($user): void {
        $user->currentAccessToken()->delete();
    }
}
