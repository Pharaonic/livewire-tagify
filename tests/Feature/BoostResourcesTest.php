<?php

declare(strict_types=1);

const BOOST_ROOT = __DIR__.'/../../resources/boost';

it('has a guideline that names the skill', function () {
    $guideline = (string) file_get_contents(BOOST_ROOT.'/guidelines/core.blade.php');

    expect($guideline)->toContain('pharaonic/livewire-tagify')
        ->and($guideline)->toContain('tagify-development')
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
        ->and($html)->toContain('`@livewireTagifyScripts`');
});

it('has skills whose frontmatter matches their folder', function () {
    $skills = glob(BOOST_ROOT.'/skills/*/SKILL.md') ?: [];

    expect($skills)->not->toBe([]);

    foreach ($skills as $path) {
        $contents = (string) file_get_contents($path);

        expect(preg_match('/\A---\n(.*?)\n---\n/s', $contents, $match))->toBe(1);

        $fields = [];

        foreach (explode("\n", $match[1]) as $line) {
            if (preg_match('/^([a-z]+):\s*(.+)$/', $line, $field) === 1) {
                $fields[$field[1]] = $field[2];
            }
        }

        expect($fields['name'] ?? null)->toBe(basename(dirname($path)))
            ->and(trim($fields['description'] ?? ''))->not->toBe('');
    }
});

it('ships the resources in the Composer archive', function () {
    expect((string) file_get_contents(__DIR__.'/../../.gitattributes'))->not->toContain('resources/boost');
});
