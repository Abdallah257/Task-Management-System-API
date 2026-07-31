<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\AuthService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class LogoutController extends Controller
{
    use ApiResponse;

    public function __invoke(Request $request, AuthService $authService)
    {
        $authService->logout($request->user());

        return $this->success(null, 'User logged out successfully.');
    }
}
