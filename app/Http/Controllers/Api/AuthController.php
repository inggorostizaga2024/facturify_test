<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Http\Requests\Api\RegisterRequest;
use App\Http\Requests\Api\LoginRequest;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(RegisterRequest $request){
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password'])
        ]);

        $token = $user->createToken($data['device_name'] ?? 'react_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ], 201);
    }

    public function login(LoginRequest $request)
    {
        $data = $request->validated();
        $user = User::where('email', $data['email'])->first();


        //condicional para validar si no es el user ni el password hasheado
        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Invalid credentials  / Credenciales Inválidas'], 401);
        }

        $token = $user->createToken($data['device_name'] ?? 'react_token')->plainTextToken;
        //devolvemos status 200
        return response()->json([
            'user' => $user,
            'token' => $token
        ], 200);

    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out Ok / Cerró sesión correctamente'], 200);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }



}
