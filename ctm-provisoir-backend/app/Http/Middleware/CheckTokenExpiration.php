<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class CheckTokenExpiration
{
    /**
     * Handle an incoming request.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        $token = $user->currentAccessToken();

        if ($token) {
            $now = Carbon::now();
            $expiresAt = Carbon::parse($token->expires_at);

            if ($now->greaterThan($expiresAt)) {
                $token->delete();
                return response()->json(['message' => 'Token expired'], 401);
            }

            $token->expires_at = $now->addMinutes(30);
            $token->save();
        }
        return $next($request);
    }
}
