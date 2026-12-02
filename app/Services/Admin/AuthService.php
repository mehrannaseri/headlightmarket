<?php

namespace App\Services\Admin;

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function login($request)
    {
        $user = Admin::where('mobile', $request->mobile)->where('status', 1)->first();

        if(! $user or Hash::check($request->password, $user->password))
            throw new \Exception('نام کاربری یا رمز عبور اشتباه است', 401);

        $refreshToken = $user->createToken($request->header('User-Agent'));

        $accessToken = auth('admin-api')
            ->claims(['refresh_id' => $refreshToken->accessToken->id])
            ->login($user);

        $user->access_token = $accessToken;
        return $user;
    }
}
