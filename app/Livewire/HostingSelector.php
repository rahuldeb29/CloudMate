<?php

namespace App\Livewire;

use Livewire\Component;

/**
 * NOT USED. Empty Livewire stub (renders resources/views/livewire/hosting-selector.blade.php,
 * which is blank). No page includes it, and Livewire's scripts are not loaded (see
 * layouts/app.blade.php). Pricing and domain search are plain Blade + JS instead:
 * components/plan-card.blade.php, assets/js/pricing.js, components/hero.blade.php.
 * Safe to delete together with its view.
 */
class HostingSelector extends Component
{
    public function render()
    {
        return view('livewire.hosting-selector');
    }
}
