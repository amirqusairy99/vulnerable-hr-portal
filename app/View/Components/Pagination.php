<?php

declare(strict_types=1);

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Pagination extends Component
{
    public function __construct(public $paginator) {}

    public function render(): View
    {
        return view('components.pagination');
    }
}
