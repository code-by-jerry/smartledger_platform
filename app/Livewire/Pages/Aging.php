<?php

namespace App\Livewire\Pages;

use App\Services\AgingService;
use Livewire\Component;

class Aging extends Component
{
    public string $partyType = '1'; // 1 customers receivable, 2 suppliers (legacy debit-side)

    public function render()
    {
        $report = AgingService::forUser(auth()->id(), (int) $this->partyType);

        return view('livewire.pages.aging')->layout('layouts.web')->with([
            'rows' => $report['rows'],
            'totals' => $report['totals'],
        ]);
    }
}
