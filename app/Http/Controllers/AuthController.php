<?php

namespace App\Http\Controllers;

use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            "nama" => "required|string|max:255",
            "email" => "required|string|email|unique:users.email",
            "password" => "required|string|confirmed|min:8",
        ]);

        $user = User::create([
            "name" => $data["nama"],
            "email" => $data["email"],
            "password" => bcrypt($data["password"]),
        ]);

        return response()->json([
            "message" => "User registered successfully",
            "user" => $user,
        ], 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            "email" => "required|email",
            "password" => "required|string"
        ]);

        $user = User::where("email", $data["email"])->first();

        if (! $user || !Hash::check($data["password"], $user->password)) {
            return response()->json(["message"  => "email atau password salah"], 401);
        }

        $token = $user->createToken("vue-app")->plainTextToken;

        return response()->json([
            "user" => $user,
            "token" => $token
        ]);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    public function logout(Request $request)
    {

        $request->user()->currentAccessToken()->delete();

        return response()->json([
            "message" => "Logged out successfully"
        ]);
    }
}
