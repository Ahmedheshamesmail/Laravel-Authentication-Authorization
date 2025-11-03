<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Services\AuthService;
class RegisterController extends Controller
{
    public function __invoke(RegisterRequest $request , AuthService $authService)
    {
         $authService->register($request->validated());

        return redirect()->to('/profile')->with('success', 'Registration successful!');
    }
}
