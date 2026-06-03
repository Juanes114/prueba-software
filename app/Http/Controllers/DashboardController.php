<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboardCharts(Request $request)
    {
        
        $selectedMonth = $request->get('month', '2025-01');
        $startDate = $selectedMonth . '-01';
 
        $endDate = date('Y-m-d', strtotime("$startDate +1 month"));


        $ordersData = DB::table('orders')
            ->select(
                DB::raw("DATE_FORMAT(date, '%d') as day"),
                DB::raw("COUNT(id) as total_orders")
            )
            ->whereBetween('date', [$startDate, $endDate])
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        $ordersChartData = [
            'days'   => $ordersData->pluck('day'),
            'orders' => $ordersData->pluck('total_orders')
        ];


        $salesData = DB::table('user_invoices')
            ->select(
                DB::raw("DATE_FORMAT(issued_at, '%d') as day"),
                DB::raw("SUM(total) as total_sales")
            )
            ->whereBetween('issued_at', [$startDate, $endDate])
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        $salesChartData = [
            'days'  => $salesData->pluck('day'),
            'sales' => $salesData->pluck('total_sales')
        ];


        $orderStatusData = DB::table('orders')
            ->select('status', DB::raw("COUNT(id) as count_status"))
            ->whereBetween('date', [$startDate, $endDate])
            ->groupBy('status')
            ->get();

        $orderStatusChartData = [
            'statuses' => $orderStatusData->pluck('status'),
            'counts'   => $orderStatusData->pluck('count_status')
        ];


        $paymentMethodData = DB::table('payments')
            ->select('payment_method', DB::raw("COUNT(id) as count_payments"))
            ->whereBetween('date', [$startDate, $endDate])
            ->groupBy('payment_method')
            ->get();

        $paymentMethodChartData = [
            'methods' => $paymentMethodData->pluck('payment_method'),
            'counts'  => $paymentMethodData->pluck('count_payments')
        ];


        $chartsData = [
            'orders'        => $ordersChartData,
            'sales'         => $salesChartData,
            'orderStatus'   => $orderStatusChartData,
            'paymentMethod' => $paymentMethodChartData,
            'selectedMonth' => $selectedMonth
        ];

        return view('admin.dashboard', compact('chartsData'));
    }
}






