<?php

declare(strict_types=1);

const BOOST_ROOT = __DIR__.'/../../resources/boost';

it('has a self-contained guideline', function () {
    $guideline = (string) file_get_contents(BOOST_ROOT.'/guidelines/core.blade.php');

    expect($guideline)->toContain('pharaonic/livewire-tagify')
        ->and($guideline)->not->toContain('-development` skill')
        ->and(substr_count($guideline, '@verbatim'))->toBe(substr_count($guideline, '@endverbatim'));
});

it('renders the guideline as Blade, as Boost does', function () {
    // Boost hides inline code from Blade by replacing backticks before it renders the guideline.
    $source = str_replace('`', '___SINGLE_BACKTICK___', (string) file_get_contents(BOOST_ROOT.'/guidelines/core.blade.php'));
    $path = tempnam(sys_get_temp_dir(), 'boost').'.blade.php';
    file_put_contents($path, $source);

    try {
        $html = str_replace('___SINGLE_BACKTICK___', '`', view()->file($path)->render());
    } finally {
        unlink($path);
    }

    expect($html)->toContain('Livewire Tagify (pharaonic/livewire-tagify)')
        ->and($html)->toContain('wire:model="skills"')
        ->and($html)->toContain('`@livewireTagifyScripts`');
});

it('ships no skills, which no Boost release for Laravel 10 installs', function () {
    expect(is_dir(BOOST_ROOT.'/skills'))->toBeFalse();
});

it('ships the resources in the Composer archive', function () {
    expect((string) file_get_contents(__DIR__.'/../../.gitattributes'))->not->toContain('resources/boost');
});
