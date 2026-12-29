<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CheckApiToken
{
    /**
     * Validasi token session pada request API (expired 2 jam).
     */
    public function handle(Request $request, Closure $next): Response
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

        $request->attributes->set('auth_user', $user);

        return $next($request);
    }
}
