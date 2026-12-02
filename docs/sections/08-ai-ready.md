## AI Ready

Livewire Tagify is AI ready on Laravel 10. It ships a [Laravel Boost](https://laravel.com/docs/boost) guideline, so the coding agent in your application (Claude Code, Cursor, Codex, Copilot, Gemini CLI, Junie…) knows how to build Tagify fields with the package.

### Requirements

Laravel Boost 1.x runs on Laravel 10.49 or later with PHP 8.1 or later; there is no Boost release for Laravel 7, 8, or 9. Boost 1.x installs guidelines only, so this line ships a guideline and no skill.

### Install

With Laravel Boost in your application, run:

```bash title="Terminal" no-line-numbers
php artisan boost:install
```

Select `pharaonic/livewire-tagify` when Boost asks which third-party guidelines to install. Boost reads the guideline from `vendor/` and adds it for the agents you choose. After updating the package, refresh it with:

```bash title="Terminal" no-line-numbers
php artisan boost:update
```

### What the Agent Learns

| Resource | Loaded | Covers |
| --- | --- | --- |
| Guideline (`resources/boost/guidelines/core.blade.php`) | In every session | Loading Tagify and `@livewireTagifyScripts`, `data-pharaonic="tagify"`, `wire:model` and `.defer` on Livewire 2, `wire:ignore`, value shapes, the shorthands, `select` and `mix` modes, and the common pitfalls |

:::tip Keep It Current
Add `@php artisan boost:update --ansi` to your Composer `post-update-cmd` scripts so the agent always matches the installed release.
:::
