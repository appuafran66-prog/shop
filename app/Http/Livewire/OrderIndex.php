<?php
namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Domains\POS\Models\Order as PosOrder;

class OrderIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;

    protected $queryString = ['search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = PosOrder::query()->orderBy('created_at', 'desc');

        if ($this->search) {
            $query->where('order_number', 'like', '%'.$this->search.'%')
                ->orWhereHas('items', function ($q) {
                    $q->where('price', 'like', '%'.$this->search.'%');
                });
        }

        $orders = $query->paginate($this->perPage);

        return view('livewire.order-index', compact('orders'));
    }
}
