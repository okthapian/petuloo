<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:create {email} {--name=Admin}', function () {
    $email = $this->argument('email');
    $name = $this->option('name');
    $password = $this->secret('Password admin (minimal 12 karakter)');
    $confirmation = $this->secret('Ulangi password');

    $validator = Validator::make(compact('email', 'name', 'password', 'confirmation'), [
        'email' => ['required', 'email', 'unique:users,email'],
        'name' => ['required', 'string', 'max:255'],
        'password' => ['required', 'string', 'min:12'],
        'confirmation' => ['same:password'],
    ]);

    if ($validator->fails()) {
        $this->error($validator->errors()->first());

        return 1;
    }

    $user = User::create(['email' => $email, 'name' => $name, 'password' => Hash::make($password)]);
    $user->is_admin = true;
    $user->save();
    $this->info('Akun admin berhasil dibuat.');

    return 0;
})->purpose('Create an admin account with an interactively entered password');
