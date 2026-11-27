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
            'success' => 'border-success-line bg-success-soft text-success',
            'warning' => 'border-warning-line bg-warning-soft text-warning',
            'danger' => 'border-danger-line bg-danger-soft text-danger',
            'info' => 'border-primary/25 bg-primary-soft text-primary',
            default => 'border-line bg-neutral-soft text-muted',
        };
    }

    public function render(): View
    {
        return view('components.badge');
    }
}
