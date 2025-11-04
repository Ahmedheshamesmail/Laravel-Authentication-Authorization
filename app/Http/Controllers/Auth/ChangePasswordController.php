<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;

class ChangePasswordController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ChangePasswordRequest $request , AuthService $authService)
    {
        if($authService->changePassword($request->validated())){
            return redirect()->back()->with('success', 'Password changed successfully');
        }
        return redirect()->back()->with('error', 'Failed to change password');
    }
}