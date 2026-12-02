<div>
    {{-- The view of the Basic Usage documentation, unchanged. --}}
    <div wire:ignore>
        <input data-pharaonic="tagify" wire:model="skills" data-direct data-suggest
               data-suggest-list='["php","laravel","livewire"]'>
    </div>

    <div wire:ignore>
        <input data-pharaonic="tagify" wire:model="keywords" data-max="5">
    </div>

    <output id="skills-value">{{ json_encode($skills) }}</output>
    <output id="keywords-value">{{ json_encode($keywords) }}</output>
    <button id="use-livewire" wire:click="useLivewire">use livewire</button>
    <button id="refresh" wire:click="$refresh">refresh</button>
</div>
