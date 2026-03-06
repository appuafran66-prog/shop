<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Payment;
use Livewire\Attributes\Url;

class PaymentsIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public $search = '';

    #[Url(except: '')]
    public $methodFilter = '';

    public $perPage = 15;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function filterByMethod(string $method): void
    {
        $this->methodFilter = $method;
        $this->resetPage();
    }

    public function render()
    {
        $query = Payment::with('order')->orderBy('created_at', 'desc');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('reference', 'like', '%'.$this->search.'%')
                  ->orWhere('amount', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->methodFilter) {
            $query->where('method', $this->methodFilter);
        }

        $payments = $query->paginate($this->perPage);

        // Stats
        $totalPayments = Payment::sum('amount');
        $transactionCount = Payment::count();
        $cashPayments = Payment::where('method', 'cash')->sum('amount');
        $cardPayments = Payment::where('method', 'card')->sum('amount');
        $otherPayments = Payment::whereNotIn('method', ['cash', 'card'])->sum('amount');

        return view('livewire.payments-index', compact(
            'payments',
            'totalPayments',
            'transactionCount',
            'cashPayments',
            'cardPayments',
            'otherPayments'
        ));
    }
}
