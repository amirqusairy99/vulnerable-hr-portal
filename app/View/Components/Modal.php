<?php

declare(strict_types=1);

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Modal extends Component
{
    public function __construct(
        public string $title = '',
        public string $size = 'md',
    ) {}

    public function widthClass(): string
    {
        return match ($this->size) {
            'sm' => 'max-w-sm',
            'lg' => 'max-w-lg',
            default => 'max-w-md',
        };
    }

    public function render(): View
    {
        return view('components.modal');
    }
}
