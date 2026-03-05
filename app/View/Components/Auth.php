<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Auth extends Component
{
    public function __construct(
        public string $title = '',
        public string $subtitle = ''
    ) {}

    public function render()
    {
        return view('components.auth');
    }
}
