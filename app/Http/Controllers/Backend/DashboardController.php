<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.dashboard.index')->only(['index']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $totalCustomers = \App\Models\User::count();
        $totalOrders = \App\Models\Order::count();
        $totalRevenue = (float) \App\Models\Order::sum('totalamount');
        $pendingQuotes = \App\Models\Quote::where('status', 'pending')->count();
        $pendingCreditCount = \App\Models\CreditApproval::where('status', 'pending')->count() ?:
            \App\Models\User::where('is_credit_approve', 'pending')->count();

        // This month metrics
        $startOfMonth = now()->startOfMonth();
        $thisMonthCustomers = \App\Models\User::where('created_at', '>=', $startOfMonth)->count();
        $thisMonthOrders = \App\Models\Order::where('created_at', '>=', $startOfMonth)->count();
        $thisMonthRevenue = (float) \App\Models\Order::where('created_at', '>=', $startOfMonth)->sum('totalamount');
        $avgOrderValue = $totalOrders > 0 ? ($totalRevenue / $totalOrders) : 0;

        // Order Status counts
        $orderStatusCounts = \App\Models\Order::select('status', \DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        // Status breakdown normalized
        $statusPending = $orderStatusCounts['pending'] ?? 0;
        $statusProcessing = $orderStatusCounts['processing'] ?? 0;
        $statusCompleted = $orderStatusCounts['completed'] ?? 0;
        $statusShipped = $orderStatusCounts['shipped'] ?? 0;
        $statusCancelled = $orderStatusCounts['cancelled'] ?? 0;
        $statusRefunded = $orderStatusCounts['refunded'] ?? 0;

        // Last 6 months monthly trend (database-driver agnostic, continuous timeline)
        $sixMonthsAgo = now()->subMonths(5)->startOfMonth();
        $recentOrdersList = \App\Models\Order::where('created_at', '>=', $sixMonthsAgo)
            ->whereNotNull('created_at')
            ->get(['totalamount', 'created_at']);

        $monthlyTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $dt = now()->subMonths($i);
            $ym = $dt->format('Y-m');
            $label = $dt->format('M Y');
            $monthlyTrend[$ym] = [
                'label' => $label,
                'revenue' => 0.0,
                'orders_count' => 0,
            ];
        }

        foreach ($recentOrdersList as $ord) {
            if ($ord->created_at) {
                $ym = $ord->created_at->format('Y-m');
                if (isset($monthlyTrend[$ym])) {
                    $monthlyTrend[$ym]['revenue'] += (float) $ord->totalamount;
                    $monthlyTrend[$ym]['orders_count']++;
                }
            }
        }

        $chartLabels = array_values(array_column($monthlyTrend, 'label'));
        $chartRevenues = array_values(array_map(function ($row) {
            return round((float) $row['revenue'], 2);
        }, $monthlyTrend));
        $chartOrderCounts = array_values(array_column($monthlyTrend, 'orders_count'));

        // Recent orders (latest 5 records)
        $recentOrders = \App\Models\Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Recent pending quotes
        $recentQuotes = \App\Models\Quote::latest()
            ->take(5)
            ->get();

        // Recent customers
        $recentCustomers = \App\Models\User::latest()
            ->take(5)
            ->get();

        return view('admin.index', compact(
            'totalCustomers',
            'totalOrders',
            'totalRevenue',
            'pendingQuotes',
            'pendingCreditCount',
            'thisMonthCustomers',
            'thisMonthOrders',
            'thisMonthRevenue',
            'avgOrderValue',
            'statusPending',
            'statusProcessing',
            'statusCompleted',
            'statusShipped',
            'statusCancelled',
            'statusRefunded',
            'chartLabels',
            'chartRevenues',
            'chartOrderCounts',
            'recentOrders',
            'recentQuotes',
            'recentCustomers'
        ));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
