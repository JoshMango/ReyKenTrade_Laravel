<?php

use App\Models\Product;
use App\Models\User;
use Database\Seeders\ProductSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

Artisan::command('shop:initialize', function () {
    // Never re-seed over a catalog that a seller has changed.
    if (! Product::exists()) {
        DB::transaction(function () {
            if ($this->call('db:seed', ['--class' => ProductSeeder::class, '--force' => true]) !== 0) {
                throw new RuntimeException('Catalog import failed.');
            }
        });
    }

    $destination = storage_path('app/public/uploads');
    File::ensureDirectoryExists($destination);
    foreach (File::files(base_path('uploads')) as $image) {
        $target = $destination.'/'.$image->getFilename();
        if (! is_file($target) && ! File::copy($image->getPathname(), $target)) {
            throw new RuntimeException('Unable to install product photos.');
        }
    }
    $this->info(Product::count().' products ready.');
})->purpose('Initialize an empty store and restore missing bundled photos');

Artisan::command('shop:promote {username}', function () {
    $user = User::where('username', $this->argument('username'))->firstOrFail();
    if ($this->confirm("Grant seller access to {$user->username} ({$user->email})?")) {
        $user->update(['isadmin' => true]);
        $this->info('Seller access enabled.');
    }
})->purpose('Grant an existing account seller access');
