<?php
namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;
use App\Domains\Customer\Models\Customer;

class CustomerIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $tierFilter = '';

    public $perPage = 10;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function filterByTier(string $tier): void
    {
        $this->tierFilter = $tier;
        $this->resetPage();
    }

    public function render()
    {
        $query = Customer::query()->orderBy('created_at', 'desc');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                  ->orWhere('email', 'like', '%'.$this->search.'%')
                  ->orWhere('phone', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->tierFilter) {
            $query->where('tier', $this->tierFilter);
        }

        $customers = $query->paginate($this->perPage);

        // Stats
        $totalCustomers = Customer::count();
        $averageSpent = Customer::avg('total_spent') ?? 0;
        $loyaltyMembers = Customer::where('loyalty_points', '>', 0)->count();
        $premiumCustomers = Customer::whereIn('tier', ['gold', 'platinum'])->count();

        // Tier counts for filter badges
        $tierCounts = [
            'all' => $totalCustomers,
            'bronze' => Customer::where('tier', 'bronze')->count(),
            'silver' => Customer::where('tier', 'silver')->count(),
            'gold' => Customer::where('tier', 'gold')->count(),
            'platinum' => Customer::where('tier', 'platinum')->count(),
        ];

        return view('livewire.customer-index', compact(
            'customers',
            'totalCustomers',
            'averageSpent',
            'loyaltyMembers',
            'premiumCustomers',
            'tierCounts'
        ));
    }
}
