<?php

namespace App\Livewire\Landing\Links;

use App\Models\Links;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.landing.links.index', [
            'links' => Links::active()->ordered()->get(),
        ]);
    }
}