<?php

declare(strict_types=1);

namespace Pharaonic\Livewire\Tagify\Tests\Browser\Fixtures;

use Livewire\Component;

/**
 * The component of the Basic Usage documentation, plus outputs and an action
 * that sets the property on the server.
 */
final class DocsProfile extends Component
{
    /** @var mixed */
    public $skills = ['php'];

    /** @var mixed */
    public $keywords = [];

    public function useLivewire(): void
    {
        $this->skills = ['livewire'];
    }

    public function render()
    {
        return view('fixtures::docs-profile');
    }
}
