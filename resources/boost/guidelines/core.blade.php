## Livewire Tagify (pharaonic/livewire-tagify)

Tagify tag inputs bound to Livewire 4 component properties, in both directions, for tags, `select` and `mix` modes. Built on `pharaonic/livewire-assistant`. Use the `tagify-development` skill for every attribute, option and pitfall.

### Conventions

- Load Tagify (`window.Tagify`, Tagify 4) yourself, then add `@livewireTagifyScripts` once to the layout. Never write a `<script>` for the package or publish its script.
- Mark the field with `data-pharaonic="tagify"` and bind it with `wire:model` (Livewire 4 semantics: plain `wire:model` waits for the next request, `.live` sends right away) or `data-property` (always right away).
- Wrap the field in `wire:ignore`; key the ignored block with `wire:key` when it can appear, disappear or needs new suggestions.
- The property holds tag objects (`[{"value":"php"}]`); with `data-direct` it holds plain values (`["php"]`), each tag's `data-key` (default `value`).
- Pass other Tagify settings as a JSON object in `data-options`; JavaScript callbacks cannot be set from markup.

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
