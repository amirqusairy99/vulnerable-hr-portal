<?php

declare(strict_types=1);

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class EmptyState extends Component
{
    public function __construct(public string $title = 'No records found', public string $description = '') {}

    public function render(): View
    {
        return view('components.empty-state');
    }
}
