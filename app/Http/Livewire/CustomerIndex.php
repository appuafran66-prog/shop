<?php
namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Customer;

class CustomerIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $tierFilter = '';

    protected $queryString = ['search', 'tierFilter'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function filterByTier($tier)
    {
        $this->tierFilter = $tier;
        $this->resetPage();
    }

    public function render()
    {
        $query = Customer::query()->orderBy('created_at', 'desc');

        if ($this->search) {
            $query->where('name', 'like', '%'.$this->search.'%')
                ->orWhere('email', 'like', '%'.$this->search.'%')
                ->orWhere('phone', 'like', '%'.$this->search.'%');
        }

        if ($this->tierFilter) {
            $query->where('tier', $this->tierFilter);
        }

        $customers = $query->paginate($this->perPage);

        // Calculate statistics
        $totalCustomers = Customer::count();
        $averageSpent = Customer::avg('total_spent') ?? 0;
        $loyaltyMembers = Customer::where('loyalty_points', '>', 0)->count();
        $premiumCustomers = Customer::whereIn('tier', ['gold', 'platinum'])->count();

        // Calculate tier counts
        $tierCounts = [
            'all' => $totalCustomers,
            'bronze' => Customer::where('tier', 'bronze')->count(),
            'silver' => Customer::where('tier', 'silver')->count(),
            'gold' => Customer::where('tier', 'gold')->count(),
            'platinum' => Customer::where('tier', 'platinum')->count(),
        ];

        return view('livewire.customer-index', [
            'customers' => $customers,
            'totalCustomers' => $totalCustomers,
            'averageSpent' => $averageSpent,
            'loyaltyMembers' => $loyaltyMembers,
            'premiumCustomers' => $premiumCustomers,
            'tierCounts' => $tierCounts,
        ]);
    }
}
