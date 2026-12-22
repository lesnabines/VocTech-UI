<?php

use App\Domain\Audit\Audit;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

Artisan::command('voctech:admin', function () {
    if (User::exists()) {
        $this->error('Bootstrap is disabled after the first user. Use Users administration.');

        return 1;
    }
    $name = $this->ask('Administrator name');
    $email = $this->ask('Administrator email');
    $password = $this->secret('Password (12+ characters, mixed case, number and symbol)');
    $v = Validator::make(compact('name', 'email', 'password'), ['name' => 'required|string|max:255', 'email' => 'required|email', 'password' => ['required', Password::min(12)->mixedCase()->numbers()->symbols()]]);
    if ($v->fails()) {
        $this->error($v->errors()->first());

        return 1;
    }
    $u = User::create(['name' => $name, 'email' => $email, 'password' => Hash::make($password), 'role' => 'admin', 'active' => true]);
    Audit::record('admin.bootstrapped', 'user', $u->id, null, ['name' => $name, 'email' => $email]);
    $this->info('Administrator created. Add a separate approver after signing in.');
})->purpose('Create the initial administrator without a default password');
