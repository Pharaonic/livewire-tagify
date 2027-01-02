# Changelog

All notable changes to this project are documented here.

## 4.2.1 - 2027-01-02

### Fixed

- The installation guide lists every package to allow so that Composer resolves a fresh Laravel 10 application: `laravel/serializable-closure` and `nesbot/carbon` were missing.

## 4.2.0 - 2026-12-04

### Added

- Supports PHP 8.6, on Laravel 13. Pest 4 cannot install on PHP 8.6, so the development dependencies also allow Pest 5 from 5.3.4 with PHPUnit 13 from 13.4.5.

## 4.1.1 - 2026-12-02

### Fixed

- On Laravel 10, Laravel Boost 1.x installs the guideline only. The guideline now carries the package's essentials itself and names the `tagify-development` skill as a Boost 2 resource (Laravel 11 and later), and the AI Ready docs say what each Boost installs.

## 4.1.0 - 2026-12-02

### Added

- The exception messages of `@livewireTagifyScripts` are translated in English and Arabic under the `tagify` namespace, and published with the `pharaonic`, `livewire-tagify`, `pharaonic-translations`, and `tagify-translations` tags. The English messages are unchanged.
- Laravel Boost resources: a guideline and the `tagify-development` skill, installed by `php artisan boost:install` when the application selects `pharaonic/livewire-tagify`.

### Behavior Changes from 4.0.x

- `php artisan vendor:publish --tag=livewire-tagify` also copies the translations to the application's lang directory, next to the deprecated script copy.

## 4.0.0 - 2026-10-25

The 4.x line for Livewire 4. The attributes, the directive, the value shapes, and the JavaScript API are the same as in 3.x. The documentation's upgrade guide lists what Livewire 4 changes in your markup.

### Added

- Livewire 4 support, on `pharaonic/livewire-assistant` 4.x.

### Changed

- `wire:model` follows Livewire 4: `.blur` and `.change` without `.live` send the tags with the component's next request, like a plain `wire:model`, and `.live` and `.lazy` send them right away.

### Security

- `data-options` can no longer write to `Object.prototype`: the keys `__proto__`, `constructor`, and `prototype` are ignored when its settings are merged.

### Compatibility

- Livewire 4.3.4 or later, the first Livewire 4 release with no known advisory.
- Laravel 10.16+ on PHP 8.1 to 8.3, Laravel 11 on PHP 8.2 to 8.4, Laravel 12 on PHP 8.2 to 8.5, and Laravel 13 on PHP 8.3 to 8.5.
- Laravel 10 starts at 10.16: Livewire 4 calls `prepareStringsForCompilationUsing()` on the Blade compiler, which earlier Laravel 10 releases lack.
- Livewire 1, 2, and 3 stay on the 1.x, 2.x, and 3.x lines.
- Tagify 4 remains your application's dependency; the suite runs on 4.39.0.
- Laravel 10 and 11 no longer receive security fixes.

## 3.1.1 - 2026-12-02

### Fixed

- On Laravel 10, Laravel Boost 1.x installs the guideline only. The guideline now carries the package's essentials itself and names the `tagify-development` skill as a Boost 2 resource (Laravel 11 and later), and the AI Ready docs say what each Boost installs.

## 3.1.0 - 2026-12-02

### Added

- The exception messages of `@livewireTagifyScripts` are translated in English and Arabic under the `tagify` namespace, and published with the `pharaonic`, `livewire-tagify`, `pharaonic-translations`, and `tagify-translations` tags. The English messages are unchanged.
- Laravel Boost resources: a guideline and the `tagify-development` skill, installed by `php artisan boost:install` when the application selects `pharaonic/livewire-tagify`.

### Security

- `data-options` can no longer write to `Object.prototype`: the keys `__proto__`, `constructor`, and `prototype` are ignored when its settings are merged.

### Behavior Changes from 3.0.x

- `php artisan vendor:publish --tag=livewire-tagify` also copies the translations to the application's lang directory, next to the deprecated script copy.

## 3.0.0 - 2026-10-25

The 3.x line for Livewire 3. The attributes, the directive, the value shapes, and the JavaScript API are the same as in 2.x. The documentation's upgrade guide lists what Livewire 3 changes in your markup.

### Added

- Livewire 3 support, on `pharaonic/livewire-assistant` 3.x.
- `wire:navigate` support: fields are cleaned up before Livewire leaves a page and mounted again on the next one.

### Changed

- `wire:model` follows Livewire 3: a plain `wire:model` sends the tags with the component's next request, and `.live`, `.lazy`, `.change`, and `.blur` send them right away. `.debounce` without `.live` is deferred too.
- The script tags carry `data-navigate-once="true"` instead of the Turbolinks and Turbo attributes.

### Fixed

- A `wire:model` field keeps its tags, and what the user is typing, when Alpine writes the property's value into it as text.

### Compatibility

- Livewire 3.8.3 or later, the first Livewire 3 release with no known advisory.
- Laravel 10.15+ on PHP 8.1 to 8.3, Laravel 11 on PHP 8.2 to 8.4, Laravel 12 on PHP 8.2 to 8.5, and Laravel 13 on PHP 8.3 to 8.5.
- Laravel 10 starts at 10.15: Livewire 3.8.3 calls `Stringable::isUrl()`, which earlier Laravel 10 releases lack.
- Livewire 1 and 2 stay on the 1.x and 2.x lines.
- Turbolinks and Turbo are not supported; Livewire 3 navigates with `wire:navigate`.
- Tagify 4 remains your application's dependency; the suite runs on 4.39.0.
- Laravel 10 and 11 no longer receive security fixes.

## 2.1.0 - 2026-12-02

### Added

- The exception messages of `@livewireTagifyScripts` are translated in English and Arabic under the `tagify` namespace, and published with the `pharaonic`, `livewire-tagify`, `pharaonic-translations`, and `tagify-translations` tags. The English messages are unchanged.
- A Laravel Boost guideline, installed by `php artisan boost:install` (Boost 1.x, Laravel 10.49 or later) when the application selects `pharaonic/livewire-tagify`.

### Security

- `data-options` can no longer write to `Object.prototype`: the keys `__proto__`, `constructor`, and `prototype` are ignored when its settings are merged.

### Behavior Changes from 2.0.x

- `php artisan vendor:publish --tag=livewire-tagify` also copies the translations to the application's lang directory, next to the deprecated script copy.

## 2.0.0 - 2026-10-24

The 2.x line for Livewire 2, and the successor of 1.2.1. A `^1.2` constraint never moves here: run `composer require pharaonic/livewire-tagify:^2.0`. The documentation's upgrade guide lists every change.

### Added

- Built on `pharaonic/livewire-assistant`: fields are found, bound to their Livewire component, and cleaned up automatically, including fields Livewire adds later.
- Two-way binding: server-side changes to the property now update the tags.
- `wire:model` keeps Livewire 2's meaning: live by default, `.defer` with the next request. `.lazy` and `.debounce` are bound too, and `data-property` binds without `wire:model`.
- Tagify's `select` and `mix` modes: a select binds one value or `null`, a mix field binds its text with the tags written as `[[{"value":"x"}]]`.
- `@livewireTagifyScripts` Blade directive with an optional CSP nonce, rendering the Assistant runtime and the integration once per page.
- `pharaonic.livewire-tagify.script` route serving the prebuilt script with content-hash cache busting.
- `data-options`: a JSON object passed to Tagify, merged over the shorthands key by key.
- `data-delimiters` for Tagify's `delimiters`, thanks to #8.
- `data-suggest`, `data-suggest-enforce`, and `data-direct` turn off with `"false"`.
- `data-suggest-list` and `data-black-list` also take a delimited list, like Tagify's own `data-whitelist`.
- Plain values from the server show the matching whitelist entry, so `data-direct` with `data-key` shows the entry's text.
- Fields outside `wire:ignore` are rebuilt after Livewire updates them.
- ES module build for bundlers such as Vite.

### Changed

- `data-component-id` is optional. Without it, or when it is empty, the field binds to the component around it.
- A bound field shows the property's value when it mounts and ignores its own `value` attribute.
- Tagify is read from `window.Tagify` when a field mounts, not when the script loads; a page without it reports `tagify-missing`.

### Deprecated

These keep working on every 2.x release.

- `<x-pharaonic-tagify::scripts />`: use `@livewireTagifyScripts`.
- The `livewire-tagify` publish tag: the script is served by the package route.
- `Pharaonic.Tagify.init()`, `Pharaonic.Tagify.load()`, and the `pharaonic.tagify.init` and `pharaonic.tagify.load` events: call `Pharaonic.assistant.scan(element)` for fields you add outside a Livewire update.

### Fixed

- A bound field sends one request per change, also with the markup of #7, which sent requests without end. Tagify's own `change` event, which carries its value as text, no longer reaches Livewire.
- `wire:change` on the field runs after the new value is written; with `wire:model.defer`, its request carries the value.
- A `wire:model` field keeps its tags, and what the user is typing, when Livewire 2 writes the property's value into it after a response.
- Tags typed while an earlier change is still on its way to the server stay in the field. The response to that change no longer replaces them with its older value.
- Fields that Livewire adds later, such as new rows, mount and bind.
- Fields whose component cannot be found no longer fail silently. The Assistant reports them with the `pharaonic:assistant:error` event.

### Compatibility

- Livewire 2.12.7 or later, the first Livewire 2 release with the fix for CVE-2024-47823.
- Laravel 7.30+, 8.75+, 9, and 10, each on the PHP minors it supports, from PHP 8.0 to 8.3.
- Tagify 4 remains your application's dependency; the suite runs on 4.39.0.
- Laravel 7, 8, 9, and 10 no longer receive security fixes.

## 1.4.0 - 2026-12-02

### Added

- The exception messages of `@livewireTagifyScripts` are translated in English and Arabic under the `tagify` namespace, and published with the `pharaonic`, `livewire-tagify`, `pharaonic-translations`, and `tagify-translations` tags. The English messages are unchanged.

### Security

- `data-options` can no longer write to `Object.prototype`: the keys `__proto__`, `constructor`, and `prototype` are ignored when its settings are merged.

### Behavior Changes from 1.3.x

- `php artisan vendor:publish --tag=livewire-tagify` also copies the translations to `resources/lang/vendor/tagify`, next to the deprecated script copy.

## 1.3.1 - 2026-10-24

### Fixed

- A `wire:model` field keeps its tags after a response that changes another property. Livewire writes the property's value into the field as text, and Tagify reloaded its tags from it, turning tag objects into `[object Object]` and dropping what the user was typing.
- Tags typed while an earlier change is still on its way to the server stay in the field. The response to that change no longer replaces them with its older value.

## 1.3.0 - 2026-10-24

The first release for Livewire 1. Releases 1.0.0 to 1.2.1 were built for Livewire 2, so Composer never installs 1.3.0 in a Livewire 2 application.

### Added

- Built on `pharaonic/livewire-assistant`: fields are found, bound to their Livewire component, and cleaned up automatically, including fields Livewire adds later.
- Two-way binding through `wire:model` or `data-property`: tag changes update the property, and server-side changes update the tags.
- Each field binds to the component around it; `data-component-id` binds to a specific component, and an empty value means the closest one.
- Tagify's `select` and `mix` modes: a select binds one value or `null`, a mix field binds its text with the tags written as `[[{"value":"x"}]]`.
- `@livewireTagifyScripts` Blade directive with an optional CSP nonce, rendering the Assistant runtime and the integration once per page.
- `pharaonic.livewire-tagify.script` route serving the prebuilt script with content-hash cache busting.
- `data-options`: a JSON object passed to Tagify, merged over the shorthands key by key.
- `data-delimiters` for Tagify's `delimiters`, thanks to #8.
- `data-suggest`, `data-suggest-enforce`, and `data-direct` turn off with `"false"`.
- `data-suggest-list` and `data-black-list` also take a delimited list, like Tagify's own `data-whitelist`.
- Plain values from the server show the matching whitelist entry, so `data-direct` with `data-key` shows the entry's text.
- `wire:change` on the field runs after the new value is written.
- Fields outside `wire:ignore` are rebuilt after Livewire updates them.
- Tagify is read from `window.Tagify` when a field mounts; a page without it reports `tagify-missing`.
- ES module build for bundlers such as Vite.

### Fixed

- A bound field sends one request per change, also with the markup of #7, which sent requests without end. Tagify's own `change` event, which carries its value as text, no longer reaches Livewire.

### Deprecated

These aliases keep working on every 1.x release.

- `<x-pharaonic-tagify::scripts />`: use `@livewireTagifyScripts`.
- The `livewire-tagify` publish tag: the script is served by the package route.
- `Pharaonic.Tagify.init()`, `Pharaonic.Tagify.load()`, and the `pharaonic.tagify.init` and `pharaonic.tagify.load` events: call `Pharaonic.assistant.scan(element)` for fields you add outside a Livewire update.

### Compatibility

- Livewire 1.3.0 to 1.3.9, except 1.3.7, which contains Livewire 2 code.
- Laravel 7.30+ and 8.75+.
- PHP 7.4, because every Livewire 1 release requires PHP 7.
- Tagify 4 remains your application's dependency; the suite runs on 4.39.0.
- Livewire 1, Laravel 7, and Laravel 8 no longer receive security fixes.
