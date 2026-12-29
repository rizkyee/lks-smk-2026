<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * [POST] /api/login
     * Autentikasi email & password dan menghasilkan token session (expired 2 jam).
     */
    public function login(Request $request): JsonResponse
    {
        $email = $request->input('email');
        $password = $request->input('password');

        if (!is_string($email) || trim($email) === '' || !is_string($password) || $password === '') {
            return response()->json([
                'status' => '00',
                'message' => 'Login Gagal, Username or Password Salah',
            ], 401);
        }

        $user = DB::table('users')->where('email', $email)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            return response()->json([
                'status' => '00',
                'message' => 'Login Gagal, Username or Password Salah',
            ], 401);
        }

        $token = Str::random(32);
        $now = Carbon::now();
        $expiredTime = $now->copy()->addHours(2);

        DB::table('users')->where('id', $user->id)->update([
            'token' => $token,
            'expired_time' => $expiredTime->format('Y-m-d H:i:s'),
            'updated_at' => $now->format('Y-m-d H:i:s'),
        ]);

        return response()->json([
            'status' => '01',
            'message' => 'Login Berhasil',
            'iduser' => (string) $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'token' => $token,
        ], 200);
    }

    /**
     * [POST] /api/ceklogin
     * Memastikan token session masih berlaku.
     */
    public function cekLogin(Request $request): JsonResponse
    {
        $token = $request->input('token');

        if (!is_string($token) || trim($token) === '') {
            return response()->json([
                'status' => '00',
                'message' => 'Token Invalid atau Expired',
            ], 401);
        }

        $user = DB::table('users')->where('token', $token)->first();

        if (!$user || !$user->expired_time || Carbon::now()->gt(Carbon::parse($user->expired_time))) {
            return response()->json([
                'status' => '00',
                'message' => 'Token Invalid atau Expired',
            ], 401);
        }

        return response()->json([
            'status' => '01',
            'message' => 'Token Valid',
            'iduser' => (string) $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ], 200);
    }

    /**
     * [POST] /api/logout
     * Menghapus token session dari database.
     */
    public function logout(Request $request): JsonResponse
    {
        $token = $request->input('token');

        if (!is_string($token) || trim($token) === '') {
            return response()->json([
                'status' => '00',
                'message' => 'Logout Gagal, Invalid Token',
            ], 401);
        }

        $user = DB::table('users')->where('token', $token)->first();

        if (!$user) {
            return response()->json([
                'status' => '00',
                'message' => 'Logout Gagal, Invalid Token',
            ], 401);
        }

        DB::table('users')->where('id', $user->id)->update([
            'token' => null,
            'expired_time' => null,
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);

        return response()->json([
            'status' => '01',
            'message' => 'Logout Berhasil',
        ], 200);
    }
}
