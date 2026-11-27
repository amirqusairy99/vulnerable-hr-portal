<?php

declare(strict_types=1);

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Alert extends Component
{
    public function __construct(public string $tone = 'info') {}

    public function classes(): string
    {
        return match ($this->tone) {
            'success' => 'bg-success-soft text-success border-success/20',
            'error' => 'bg-danger-soft text-danger border-danger/20',
            default => 'bg-primary-soft text-primary border-primary/20',
        };
    }

    public function render(): View
    {
        return view('components.alert');
    }
}
