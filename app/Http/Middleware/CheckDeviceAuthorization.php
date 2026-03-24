<?php

namespace App\Http\Middleware;

use App\Models\UserDevice;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckDeviceAuthorization
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. If user is not logged in, let them pass
        if (!auth()->check()) {
            return $next($request);
        }

        $user = auth()->user();

        // 2. ADMIN BYPASS (Admin can login from ANY device)
        // We check email directly to ensure admin always has access
        if ($user->email === 'admin@test.com') {
            return $next($request);
        }

        // 3. Check Device Token
        $token = $request->cookie('device_token');

        // Case A: No Token (New Device)
        if (!$token) {
            $token = \Str::random(60);

            UserDevice::create([
                'user_id' => $user->id,
                'device_token' => $token,
                'is_approved' => false,
                'is_rejected' => false,
            ]);

            cookie()->queue(cookie('device_token', $token, 60 * 24 * 365));
            auth()->logout();

            return redirect()->route('login')->with('status', 'New device detected! Please wait for Admin approval.');
        }

        // Case B: Token Found
        $device = UserDevice::where('user_id', $user->id)
                             ->where('device_token', $token)
                             ->first();

        // If device record exists
        if ($device) {
            if ($device->is_rejected) {
                auth()->logout();
                return redirect()->route('login')->with('status', 'Your device access has been REJECTED.');
            }

            if (!$device->is_approved) {
                auth()->logout();
                return redirect()->route('login')->with('status', 'This device is not approved yet.');
            }

            // Approved Device
            return $next($request);
        }

        // Case C: Ghost Cookie (Cookie exists, but no DB record)
        // Delete cookie and logout
        auth()->logout();
        return redirect()->route('login')
            ->with('status', 'Device not recognized. Please clear cookies and try again.')
            ->withCookie(cookie('device_token', '', -60));
    }
}