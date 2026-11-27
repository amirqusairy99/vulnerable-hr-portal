<?php

declare(strict_types=1);

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Input extends Component
{
    public function __construct(
        public string $label = '',
        public string $name = '',
        public ?string $value = null,
        public string $type = 'text',
        public bool $required = false,
        public string $help = '',
    ) {}

    public function render(): View
    {
        return view('components.input');
    }
}
