## Upgrade Guide

### From 1.3 to 1.4

1.4.0 needs no code change.

- **Security:** `data-options` ignores the keys `__proto__`, `constructor`, and `prototype`. Before, `data-options='{"__proto__": {...}}'` changed `Object.prototype` for the whole page. If your application builds `data-options` from user input, update.
- **Translations:** the `InvalidArgumentException` messages of `@livewireTagifyScripts` are translated (English and Arabic) and follow the application's locale. The English messages are unchanged. They are published with `--tag=tagify-translations`, and also with the `livewire-tagify` and `pharaonic` tags, so publishing with `--tag=livewire-tagify` now copies `resources/lang/vendor/tagify` next to the old script. See [Translations](#translations).

### From 1.0 to 1.2

Releases 1.0.0 to 1.2.1 were built for Livewire 2. The 1.x line continues at 1.3.0 for Livewire 1, so Composer never moves a Livewire 2 application from 1.2.1 to it.

- **On Livewire 2:** require the 2.x line, which is the same integration for Livewire 2:

```bash title="Terminal" no-line-numbers
composer require pharaonic/livewire-tagify:^2.0
```

Then read the [2.x documentation](https://pharaonic.dev/packages/livewire/tagify/2.x).

- **On Livewire 1:** require 1.x and replace the names of 1.2.1. They still work on every 1.x release, but they are deprecated:

| 1.2.1 | 1.x |
| --- | --- |
| `<x-pharaonic-tagify::scripts />` | `@livewireTagifyScripts` |
| `php artisan vendor:publish --tag=livewire-tagify` and a `<script>` for `vendor/pharaonic/pharaonic.tagify.min.js` | nothing to publish: `@livewireTagifyScripts` loads the script from the package route |
| `Pharaonic.Tagify.init()` | `Pharaonic.assistant.scan(document)` |
| `Pharaonic.Tagify.load(target, componentId)` | `Pharaonic.assistant.scan(target)`, with `data-component-id` on the field when it binds to another component |
| the `pharaonic.tagify.init` and `pharaonic.tagify.load` window events | `Pharaonic.assistant.scan(element)` |
| `data-component-id` required on every field | optional: a field binds to the closest component |

Remove a published `public/vendor/pharaonic/pharaonic.tagify.min.js` once no page loads it. The `data-*` shorthands and the dropdown defaults are those of 1.2.1; see [Binding](#binding) for the bound values on Livewire 1 and [Options](#options) for the shorthands.

### Between Livewire Lines

Every Livewire major has its own line: 1.x for Livewire 1, 2.x for Livewire 2, 3.x for Livewire 3, and 4.x for Livewire 4. When you upgrade Livewire, require the line of the new major and read its documentation.
