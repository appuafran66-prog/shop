<?php
namespace App\Http\Livewire;

use Livewire\Component;
use App\Domains\Reports\SalesReportService;

class SalesDashboard extends Component
{
    public $daily = [];
    public $labels = [];

    public function mount(SalesReportService $svc)
    {
        $data = $svc->daily(30);
        $this->labels = $data->pluck('date')->toArray();
        $this->daily = $data->pluck('total')->toArray();
    }

    public function render()
    {
        return view('livewire.sales-dashboard');
    }
}
