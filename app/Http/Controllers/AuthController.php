<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        $user = User::where('email', $credentials['email'])->where('is_active', true)->with('user_type')->first();
        if($user){
            if(Hash::check($credentials['password'], $user->password)){
                if (Auth::attempt($credentials)) {
                    return response()->json([
                        'message' => 'Login Successful',
                        'user' => $user,
                        'token' => $user->createToken('auth_token')->plainTextToken,
                    ], 200);
                }
            }
            return response()->json(['message' => 'Invalid Password'], 401);
        }
        return response()->json(['message' => 'Invalid Email'], 401);
    }

    public function register(Request $request)
    {
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'user_type_id' => 'required|exists:user_types,id',
        ]);



    }

    public function logout(Request $request)
    {
        auth()->user()->tokens()->delete();
        return response()->json(['message' => 'Logged out successfully'], 200);
    }
}
