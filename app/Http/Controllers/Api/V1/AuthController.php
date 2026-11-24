<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterPuskesmasAdminRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(RegisterPuskesmasAdminRequest $request): UserResource
    {
        $user = User::query()->create([
            'name' => $request->string('name')->toString(),
            'email' => $request->string('email')->toString(),
            'password' => $request->string('password')->toString(),
            'role' => 'puskesmas_admin',
            'puskesmas_id' => $request->integer('puskesmas_id'),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return new UserResource($user->load('puskesmas'));
    }

    public function login(LoginRequest $request): UserResource
    {
        if (! Auth::attempt($request->safe()->only(['email', 'password']))) {
            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ]);
        }

        $request->session()->regenerate();

        return new UserResource($request->user()->load('puskesmas'));
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Sesi ditutup.']);
    }

    public function me(Request $request): UserResource
    {
        return new UserResource($request->user()->load('puskesmas'));
    }
}
