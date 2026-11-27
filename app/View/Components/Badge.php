<?php

declare(strict_types=1);

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Badge extends Component
{
    public function __construct(public string $tone = 'neutral') {}

    public function classes(): string
    {
        return match ($this->tone) {
            'success' => 'bg-success-soft text-success',
            'warning' => 'bg-warning-soft text-warning',
            'danger' => 'bg-danger-soft text-danger',
            'info' => 'bg-primary-soft text-primary',
            default => 'bg-neutral-soft text-muted',
        };
    }

    public function render(): View
    {
        return view('components.badge');
    }
}
