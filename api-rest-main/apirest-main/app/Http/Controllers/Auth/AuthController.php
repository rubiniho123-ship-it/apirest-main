<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

class AuthController extends Controller
{
    // funcion para login
    public function login()
    {
        $credentials = request(['email', 'password']);

        if (! $token = auth()->attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return $this->respondWithToken($token);
    }

    //datos del usuario autenticado
    public function me()
    {
        return response()->json(auth()->user());
    }

    //funcion para logout
    public function logout()
    {
        auth()->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }

    //funcion para refresh token
    public function refresh()
    {
        return $this->respondWithToken(auth()->refresh());
    }

    //funcion para responder con token
    protected function respondWithToken($token)
    {
        // $permissions = auth('api')->user()->getAllPermissions()->map(function ($permission) {
        //     return $permission->name;
        // });
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth()->factory()->getTTL() * 60,
            "user" => [
                "full_name" => auth('api')->user()->name . ' ' . auth('api')->user()->surname,
                "email" => auth('api')->user()->email,
                // "avatar" => auth('api')->user()->avatar ? env("APP_URL") . "storage/" . auth('api')->user()->avatar : NULL,
                // "role" => [
                //     "id" => auth('api')->user()->role->id,
                //     "name" => auth('api')->user()->role->name
                // ],
                // "permissions" => $permissions,
            ]
        ]);
    }
}
