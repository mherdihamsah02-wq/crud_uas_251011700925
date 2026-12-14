<?php

namespace App\Providers;

use App\Models\Fashion;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

/**
 * Hanya aktif saat DB_CONNECTION=sqlite dan bukan perintah artisan (mis. di Wasmer).
 * Lokal dengan MySQL cukup: php artisan migrate --seed
 */
class AutoSetupServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if ($this->app->runningInConsole() || config('database.default') !== 'sqlite') {
            return;
        }

        try {
            $file = config('database.connections.sqlite.database');
            if ($file && $file !== ':memory:' && ! is_file($file)) {
                @mkdir(dirname($file), 0775, true);
                touch($file);
            }

            if (! Schema::hasTable('users') || ! Schema::hasTable('fashions')) {
                Artisan::call('migrate', ['--force' => true]);
            }

            if (User::count() === 0 || Fashion::count() === 0) {
                Artisan::call('db:seed', ['--force' => true]);
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
