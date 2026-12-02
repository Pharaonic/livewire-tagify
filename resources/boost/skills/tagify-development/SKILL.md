---
name: tagify-development
description: Building Tagify tag inputs bound to Livewire 4 properties with pharaonic/livewire-tagify (data-pharaonic="tagify", wire:model and data-property binding, data-direct values, suggestion shorthands, data-options, select and mix modes, dynamic fields, wire:navigate). Use when adding, changing or testing a tags, select or mentions field in a Livewire component.
---

# Livewire Tagify Development

## When to use this skill

Use this skill when you add or change a Tagify field in a Livewire 4 component, bind tags, a single choice or mentions to a property, change its suggestions or settings, or test such a field.

## Setup

The package and `pharaonic/livewire-assistant` are auto-discovered; there is no configuration. Tagify 4 is the application's dependency: load it from a CDN or expose it from npm (`window.Tagify = Tagify`). Then add the scripts once to the layout, before or after `@livewireScripts`:

```blade
@livewireScripts
@livewireTagifyScripts
```

With a CSP nonce: `@livewireTagifyScripts(['nonce' => $cspNonce])`; `nonce` is the only option. Bundlers can import `vendor/pharaonic/livewire-assistant/dist/livewire-assistant.esm.js` and `vendor/pharaonic/livewire-tagify/dist/livewire-tagify.esm.js` instead of the directive.

## Features

### Binding

```php
namespace App\Livewire;

use Livewire\Component;

class Profile extends Component
{
    public $skills = ['php'];

    public function render()
    {
        return view('livewire.profile');
    }
}
```

```blade
<div wire:ignore>
    <input data-pharaonic="tagify" wire:model="skills" data-direct>
</div>
```

- `wire:model` sends the change with the next request; `wire:model.live` and `.lazy` right away. `.blur` and `.change` alone wait for the next request on Livewire 4; `.live.blur` or `.live.debounce.500ms` send right away. `data-property="filters.tags"` binds without `wire:model`, always right away, and wins over it.
- Setting the property on the server updates the tags.
- `data-component-id="{{ $this->getId() }}"` binds to another component; empty or absent means the closest one.
- `wire:change` on the field runs after the new value is written.

### Value shapes

| Field | Property |
| --- | --- |
| tags | `[{"value":"php"}]` |
| tags with `data-direct` | `["php"]`; `data-key="id"` binds each tag's `id` |
| `select` mode | one tag object or `null`; with `data-direct`, one value or `null` |
| `mix` mode | text with tags, such as `Hi [[{"value":"Mona"}]]` |

### Shorthand attributes

`data-suggest-list` (whitelist, JSON array or delimited list), `data-black-list`, `data-suggest` (open suggestions on focus), `data-suggest-enforce` (only suggestions), `data-max` (maxTags), `data-delimiters`, `data-classname` (dropdown class), `data-value` (the suggestion field shown and searched). Switches are on when present and off with `"false"`. Suggestion objects need a `value` field.

### data-options

Any other Tagify setting as a JSON object, merged over the defaults and shorthands key by key: `data-options='@json(["maxTags" => $limit, "dropdown" => ["maxItems" => 10]])'`. Invalid JSON is reported as `invalid-options`. The keys `__proto__`, `constructor` and `prototype` are ignored.

### Dynamic fields

Fields Livewire adds mount by themselves; removed fields are cleaned up; `wire:navigate` is supported. For fields added with JavaScript call `Pharaonic.assistant.scan(container)` and `Pharaonic.assistant.destroy(container)`.

## Pitfalls

- Inside `wire:ignore`, new attributes from the server (such as a new `data-suggest-list`) are not applied: change the block's `wire:key` so Livewire replaces it.
- Keep labels and `@error` messages outside `wire:ignore`, or they never update.
- A field outside `wire:ignore` is rebuilt after every update, which closes an open dropdown.
- Do not listen to Tagify's own `change` event on a bound field: it never reaches Livewire or listeners; use `wire:change`.
- Without Tagify on `window.Tagify` once the page has loaded, the field reports `tagify-missing`.
- Deprecated, still working: `<x-pharaonic-tagify::scripts />`, `Pharaonic.Tagify.init()`/`.load()`, and the `pharaonic.tagify.init`/`.load` events.

## Testing

Test the component's property and actions with `Livewire::test(Profile::class)->set('skills', ['php', 'laravel'])->call('save')`. The browser binding itself needs a browser test (Dusk or Playwright) on a page with Tagify, `@livewireScripts` and `@livewireTagifyScripts`.
