<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Livewire\Component;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Carbon\Carbon::setLocale('fr');
        //setlocale(LC_TIME, 'fr', 'fr_FR', 'fr_FR.ISO8859-1');

        Component::macro('notify', function (string $message, string $title = '', string $secondary = '', $type = 'success') {
            $this->dispatch('notify', compact('message', 'title', 'secondary', 'type'));
        });
    }
}
