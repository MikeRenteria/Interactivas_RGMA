<?php

namespace App\Livewire;

use Livewire\Component;

class PortfolioManager extends Component
{
    public $activeTab = 'inicio';

    public function switchTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function render()
    {
        return view('livewire.portfolio-manager')->layout('components.layouts.app'); 
    }
}