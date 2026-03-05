<?php
namespace App\Domains\Reports;

use App\Domains\POS\Models\Order;
use Illuminate\Support\Facades\DB;

class SalesReportService
{
    public function daily($days = 30)
    {
        return Order::select(DB::raw("DATE(created_at) as date"), DB::raw('COUNT(*) as orders'), DB::raw('SUM(total) as total'))
            ->where('created_at', '>=', now()->subDays($days))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();
    }

    public function weekly($weeks = 12)
    {
        return Order::select(DB::raw("YEARWEEK(created_at,1) as yearweek"), DB::raw('COUNT(*) as orders'), DB::raw('SUM(total) as total'))
            ->where('created_at', '>=', now()->subWeeks($weeks))
            ->groupBy(DB::raw('YEARWEEK(created_at,1)'))
            ->orderBy('yearweek')
            ->get();
    }

    public function monthly($months = 12)
    {
        return Order::select(DB::raw("DATE_FORMAT(created_at, '%Y-%m') as ym"), DB::raw('COUNT(*) as orders'), DB::raw('SUM(total) as total'))
            ->where('created_at', '>=', now()->subMonths($months))
            ->groupBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m')"))
            ->orderBy('ym')
            ->get();
    }
}
