<?php

namespace App\Livewire;

use App\Models\Party;
use Livewire\Component;

class GlobalSearch extends Component
{
    public string $query = '';

    public function render()
    {
        $term = trim($this->query);
        $results = collect();

        if (mb_strlen($term) >= 2) {
            $results = Party::ownedBy()
                ->where('is_active', true)
                ->where(function ($q) use ($term) {
                    $q->where('name', 'like', '%' . $term . '%')
                        ->orWhere('phone', 'like', '%' . $term . '%');
                })
                ->orderBy('name')
                ->limit(8)
                ->get(['id', 'name', 'phone', 'party_type']);
        }

        return view('livewire.global-search', [
            'results' => $results,
            'term' => $term,
        ]);
    }
}
