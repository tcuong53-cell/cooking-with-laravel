<?php

namespace App\View\Components\Kocina;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class LayoutClean extends Component
{
    public function __construct(
        public ?string $locale = null,
        public ?string $bodyClasses = null
    ) {}

    public function render(): View
    {
        return view('kocina.layout-clean');
    }
}
