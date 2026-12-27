<?php

namespace App\Livewire;

use App\Models\Policy;
use Livewire\Component;

class PolicyPage extends Component
{
    public Policy $policy;

    public function mount(string $slug): void
    {
        $this->policy = Policy::where('slug', $slug)->where('is_active', true)->firstOrFail();
    }

    public function render()
    {
        return view('livewire.policy-page', [
            'policy' => $this->policy,
        ])->title($this->policy->localized_title.' — VELORA');
    }
}
