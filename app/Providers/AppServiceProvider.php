<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Auth::viaRequest('bearer', function (Request $request): ?User {
            $token = $request->bearerToken();

            return $token ? User::where('api_token', hash('sha256', $token))->first() : null;
        });
    }
}
