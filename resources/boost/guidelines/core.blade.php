## Livewire Tagify (pharaonic/livewire-tagify)

Tagify tag inputs bound to Livewire 3 component properties, in both directions, for tags, `select` and `mix` modes. Built on `pharaonic/livewire-assistant`. With Laravel Boost 2 (Laravel 11 and later), the `tagify-development` skill covers every attribute, option and pitfall; the essentials are below.

### Conventions

- Load Tagify (`window.Tagify`, Tagify 4) yourself, then add `@livewireTagifyScripts` once to the layout. Never write a `<script>` for the package or publish its script.
- Mark the field with `data-pharaonic="tagify"` and bind it with `wire:model` (Livewire 3 semantics: plain `wire:model` waits for the next request, `.live` sends right away) or `data-property` (always right away).
- Wrap the field in `wire:ignore`; key the ignored block with `wire:key` when it can appear, disappear or needs new suggestions.
- The property holds tag objects (`[{"value":"php"}]`); with `data-direct` it holds plain values (`["php"]`), each tag's `data-key` (default `value`).
- Pass other Tagify settings as a JSON object in `data-options`; JavaScript callbacks cannot be set from markup.
- Shorthands: `data-suggest-list`, `data-black-list`, `data-suggest`, `data-suggest-enforce`, `data-max`, `data-delimiters`, `data-classname`, `data-value`, `data-key`. Switches are on when present and off with `"false"`.
- Inside `wire:ignore`, new attributes from the server are not applied; keep labels and validation messages outside it. Listen with `wire:change`, never Tagify's own `change` event.
- `data-component-id` set to a component's `$this->getId()` binds to it; fields added with JavaScript need `Pharaonic.assistant.scan(container)`.

### Main features

@verbatim
<code-snippet name="A bound tag field with suggestions" lang="blade">
<div wire:ignore>
    <input data-pharaonic="tagify" wire:model.live="skills" data-direct data-suggest
           data-suggest-list='["php","laravel","livewire"]' data-max="5">
</div>
</code-snippet>
@endverbatim

@verbatim
<code-snippet name="Select and mix modes" lang="blade">
<div wire:ignore>
    <input data-pharaonic="tagify" wire:model="country" data-direct
           data-options='{"mode": "select", "enforceWhitelist": true, "whitelist": ["eg", "jo"]}'>
</div>

<div wire:ignore>
    <textarea data-pharaonic="tagify" wire:model="note"
              data-options='{"mode": "mix", "pattern": "@", "whitelist": ["Mona", "Omar"]}'></textarea>
</div>
</code-snippet>
@endverbatim
