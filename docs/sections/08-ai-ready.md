## AI Ready

Livewire Tagify is AI ready. It ships [Laravel Boost](https://laravel.com/docs/boost) resources, so the coding agent in your application (Claude Code, Cursor, Codex, Copilot, Gemini CLI, Junie…) knows how to build Tagify fields with the package.

### Requirements

Laravel Boost 2 runs on Laravel 11 and later and installs the guideline and the skill. On Laravel 10, only Boost 1.x installs, and it installs guidelines only: your agent gets the guideline, which carries the package's essentials, but not the skill.

### Install

With Laravel Boost in your application, run:

```bash title="Terminal" no-line-numbers
php artisan boost:install
```

Select `pharaonic/livewire-tagify` when Boost asks which third-party guidelines and skills to install. Boost reads them from `vendor/` and adds them for the agents you choose. After updating the package, refresh them with:

```bash title="Terminal" no-line-numbers
php artisan boost:update
```

### What the Agent Learns

| Resource | Loaded | Covers |
| --- | --- | --- |
| Guideline (`resources/boost/guidelines/core.blade.php`) | In every session | Loading Tagify and `@livewireTagifyScripts`, `data-pharaonic="tagify"`, `wire:model` on Livewire 4, `wire:ignore`, value shapes, `select` and `mix` modes |
| Skill `tagify-development` (Boost 2, Laravel 11 and later) | When the agent works on a tag field | Every attribute and shorthand, `data-options`, dynamic fields, the deprecated aliases, pitfalls and testing |

:::tip Keep Them Current
Add `@php artisan boost:update --ansi` to your Composer `post-update-cmd` scripts so the agent always matches the installed release.
:::
