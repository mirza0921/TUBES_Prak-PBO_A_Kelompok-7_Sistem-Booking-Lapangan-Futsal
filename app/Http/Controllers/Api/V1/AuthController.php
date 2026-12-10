<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:120', 'email' => 'required|email|unique:users', 'phone' => 'nullable|string|max:30', 'password' => 'required|string|min:8']);
        $user = User::create([...$data, 'role' => 'customer']);
        return response()->json(['success' => true, 'message' => 'Registrasi berhasil.', 'data' => ['user' => $user]], 201);
    }
    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        $user = User::where('email', $data['email'])->first();
        if (!$user || !Hash::check($data['password'], $user->password)) throw ValidationException::withMessages(['email' => ['Email atau password salah.']]);
        return response()->json(['success' => true, 'message' => 'Login berhasil.', 'data' => ['user' => $user, 'token' => $user->createToken('api')->plainTextToken]]);
    }
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['success' => true, 'message' => 'Logout berhasil.', 'data' => null]);
    }
    public function profile(Request $request)
    {
        return response()->json(['success' => true, 'message' => 'Profil pengguna.', 'data' => $request->user()]);
    }
    public function updateProfile(Request $request)
    {
        $data = $request->validate(['name' => 'sometimes|string|max:120', 'phone' => 'nullable|string|max:30', 'email' => 'sometimes|email|unique:users,email,' . $request->user()->id]);
        $request->user()->update($data);
        return response()->json(['success' => true, 'message' => 'Profil diperbarui.', 'data' => $request->user()->fresh()]);
    }
}
