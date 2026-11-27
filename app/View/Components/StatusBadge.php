<?php

declare(strict_types=1);

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class StatusBadge extends Component
{
    public function __construct(public string $status = 'draft') {}

    public function tone(): string
    {
        return match (strtolower($this->status)) {
            'approved', 'paid' => 'success',
            'pending', 'submitted' => 'warning',
            'rejected', 'declined' => 'danger',
            default => 'neutral',
        };
    }

    public function render(): View
    {
        return view('components.status-badge');
    }
}
