<?php

declare(strict_types=1);

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Button extends Component
{
    public function __construct(
        public string $variant = 'secondary',
        public string $type = 'button',
    ) {}

    public function classes(): string
    {
        return match ($this->variant) {
            'primary' => 'nw-btn-primary',
            'danger' => 'nw-btn-danger',
            default => 'nw-btn-secondary',
        };
    }

    public function render(): View
    {
        return view('components.button');
    }
}
