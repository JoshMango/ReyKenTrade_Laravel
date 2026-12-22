<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

Artisan::command('shop:promote {username}', function () {
    $user = User::where('username', $this->argument('username'))->firstOrFail();
    if ($this->confirm("Grant seller access to {$user->username} ({$user->email})?")) {
        $user->update(['isadmin' => true]);
        $this->info('Seller access enabled.');
    }
})->purpose('Grant an existing account seller access');
