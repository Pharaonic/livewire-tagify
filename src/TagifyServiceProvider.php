<?php

declare(strict_types=1);

namespace Pharaonic\Livewire\Tagify;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Pharaonic\Livewire\Assistant\AssistantServiceProvider;

final class TagifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // The directive builds on @livewireAssistantScripts, whatever the provider order.
        $this->app->register(AssistantServiceProvider::class);
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../routes/tagify.php');

        Blade::directive('livewireTagifyScripts', [Script::class, 'directive']);
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'tagify');

        // Deprecated aliases: <x-pharaonic-tagify::scripts /> and publishing the script with the "livewire-tagify" tag.
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'pharaonic-tagify');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                Script::path() => public_path('vendor/pharaonic/pharaonic.tagify.min.js'),
            ], 'livewire-tagify');

            $this->publishes([
                __DIR__.'/../resources/lang' => $this->langPath().'/vendor/tagify',
            ], ['pharaonic', 'livewire-tagify', 'pharaonic-translations', 'tagify-translations']);
        }
    }

    /**
     * The application's lang directory: lang/ from Laravel 9 when it exists, resources/lang before.
     */
    private function langPath(): string
    {
        $path = $this->app->make('path.lang');

        return is_string($path) ? $path : $this->app->resourcePath('lang');
    }
}
