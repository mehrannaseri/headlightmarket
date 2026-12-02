<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\LoginRequest;
use App\Http\Resources\Api\Admin\Authresource;
use App\Services\Admin\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    private AuthService $authService;



    /**
     * @param AuthService $authService
     */
    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }



    public function login(LoginRequest $request)
    {
        $auth = $this->authService->login($request);

        return $this->success(new Authresource($auth));
    }
}
