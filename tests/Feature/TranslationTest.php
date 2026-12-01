<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Pharaonic\Livewire\Tagify\Script;

/**
 * @return array<string, string>
 */
function tagifyMessages(string $locale): array
{
    return require __DIR__.'/../../resources/lang/'.$locale.'/messages.php';
}

function thrownMessage(callable $callback): string
{
    try {
        $callback();
    } catch (InvalidArgumentException $exception) {
        return $exception->getMessage();
    }

    throw new RuntimeException('No InvalidArgumentException was thrown.');
}

it('ships every message in English and Arabic', function () {
    expect(array_keys(tagifyMessages('ar')))->toBe(array_keys(tagifyMessages('en')))
        ->and(tagifyMessages('en'))->each->toBeString()->not->toBeEmpty()
        ->and(tagifyMessages('ar'))->each->toBeString()->not->toBeEmpty();
});

it('keeps the English messages of earlier releases', function () {
    expect(thrownMessage(fn () => Script::validate('nonce')))
        ->toBe('The options of @livewireTagifyScripts must be an array.')
        ->and(thrownMessage(fn () => Script::validate(['nonse' => 'x', 'other' => 1])))
        ->toBe('Unknown @livewireTagifyScripts option: nonse, other. The only option is "nonce".')
        ->and(thrownMessage(fn () => Script::validate(['nonce' => 123])))
        ->toBe('The "nonce" option of @livewireTagifyScripts must be a string.');
});

it('follows the current locale', function () {
    app()->setLocale('ar');

    expect(thrownMessage(fn () => Script::validate(['nonce' => 123])))
        ->toBe(tagifyMessages('ar')['nonce_not_string']);

    app()->setLocale('en');

    expect(thrownMessage(fn () => Script::validate(['nonce' => 123])))
        ->toBe(tagifyMessages('en')['nonce_not_string']);
});

it('reports a missing Livewire Assistant directive', function () {
    $directives = Blade::getCustomDirectives();
    $property = new ReflectionProperty(Blade::getFacadeRoot(), 'customDirectives');
    $property->setAccessible(true);
    $property->setValue(Blade::getFacadeRoot(), array_diff_key($directives, ['livewireAssistantScripts' => true]));

    try {
        expect(thrownMessage(fn () => Script::directive('')))->toBe(tagifyMessages('en')['assistant_missing']);
    } finally {
        $property->setValue(Blade::getFacadeRoot(), $directives);
    }
});

it('lets the application override a message', function () {
    $directory = $this->app['path.lang'].'/vendor/tagify/en';

    if (! is_dir($directory)) {
        mkdir($directory, 0777, true);
    }

    file_put_contents($directory.'/messages.php', "<?php\n\nreturn ['nonce_not_string' => 'Custom nonce message.'];\n");

    try {
        expect(thrownMessage(fn () => Script::validate(['nonce' => 123])))->toBe('Custom nonce message.')
            ->and(thrownMessage(fn () => Script::validate('nonce')))->toBe(tagifyMessages('en')['options_not_array']);
    } finally {
        unlink($directory.'/messages.php');
        rmdir($directory);

        if (scandir(dirname($directory)) === ['.', '..']) {
            rmdir(dirname($directory));
        }
    }
});
