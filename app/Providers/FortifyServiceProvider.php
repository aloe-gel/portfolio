<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Fortify::loginView(fn () => Inertia::render('Login'));
        Fortify::authenticateUsing(function (Request $request) {
            $user = User::where('email', $request->input('email'))->first();
            // Equalize the password check for unknown accounts.
            $hash = $user?->password ?? '$2y$12$Yr/ZnxmoiDtyjQCceiyli.zxy7zXk02UNVPwGvIm54sPPsYz6M0sa';

            $password = $request->string('password')->toString();
            if (strlen($password) > 72 || ! password_verify($password, $hash) || ! $user?->is_admin) {
                return null;
            }

            if (Hash::needsRehash($user->password)) {
                $user->forceFill(['password' => Hash::make($request->input('password'))])->save();
            }

            return $user;
        });
    }
}
