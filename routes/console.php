<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

Artisan::command('portfolio:admin {email} {--reset : Rotate the password of an existing administrator}', function () {
    $email = Str::lower(trim($this->argument('email')));
    $user = User::where('email', $email)->first();

    if ($user && (! $this->option('reset') || ! $user->is_admin)) {
        $this->error('That email is already in use. Use --reset to rotate an existing administrator password.');

        return 1;
    }

    $password = $this->secret('Administrator password (at least 14 characters)');
    $validation = Validator::make(compact('email', 'password'), [
        'email' => ['required', 'email', 'max:254'],
        'password' => ['required', 'string', 'min:14', 'max:72'],
    ]);

    if ($validation->fails() || strlen((string) $password) > 72) {
        $this->error($validation->errors()->first() ?: 'Use a password of at most 72 bytes.');

        return 1;
    }

    if ($password !== $this->secret('Confirm password')) {
        $this->error('Passwords must match.');

        return 1;
    }

    if ($user) {
        $user->forceFill(['password' => Hash::make($password), 'remember_token' => Str::random(60)])->save();
    } else {
        $admin = new User;
        $admin->forceFill(['email' => $email, 'name' => 'Administrator', 'password' => Hash::make($password), 'is_admin' => true])->save();
    }

    $this->info('Administrator credentials saved.');

    return 0;
})->purpose('Provision or recover the portfolio administrator from the server console');
