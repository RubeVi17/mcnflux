<?php

namespace App\Http\Controllers;

use App\Models\WorkOrder;
use App\Models\Quotation;
use App\Models\Client;
use App\Models\ClientVehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->input('period', '30'); // 7, 30, 90 días

        // ====================================
        // MÉTRICAS PRINCIPALES
        // ====================================
        
        // Órdenes de trabajo
        $totalWorkOrders = WorkOrder::count();
        $activeWorkOrders = WorkOrder::whereIn('status', ['pending', 'in_progress'])->count();
        $completedWorkOrders = WorkOrder::where('status', 'completed')->count();
        $pendingWorkOrders = WorkOrder::where('status', 'pending')->count();

        // Cotizaciones
        $totalQuotations = Quotation::count();
        $pendingQuotations = Quotation::where('status', 'pending')->count();
        $approvedQuotations = Quotation::where('status', 'approved')->count();
        $quotationApprovalRate = $totalQuotations > 0 
            ? round(($approvedQuotations / $totalQuotations) * 100, 1) 
            : 0;

        // Clientes y Vehículos
        $totalClients = Client::count();
        $totalVehicles = ClientVehicle::count();
        $newClientsThisMonth = ClientVehicle::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // ====================================
        // INGRESOS
        // ====================================
        
        $totalRevenue = Quotation::where('status', 'approved')->sum('total');
        $revenueThisMonth = Quotation::where('status', 'approved')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total');
        
        $revenueLastMonth = Quotation::where('status', 'approved')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->sum('total');
        
        $revenueGrowth = $revenueLastMonth > 0 
            ? round((($revenueThisMonth - $revenueLastMonth) / $revenueLastMonth) * 100, 1)
            : 0;

        // ====================================
        // GRÁFICOS
        // ====================================

        // Órdenes por status (últimos X días)
        $workOrdersByStatus = WorkOrder::select('status', DB::raw('count(*) as count'))
            ->where('created_at', '>=', now()->subDays($period))
            ->groupBy('status')
            ->get()
            ->map(function ($item) {
                return [
                    'status' => $item->status,
                    'count' => $item->count,
                    'label' => $this->getStatusLabel($item->status),
                ];
            });

        // Ingresos por día (últimos 30 días)
        $revenueByDay = Quotation::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total) as total')
            )
            ->where('status', 'approved')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->date,
                    'total' => (float) $item->total,
                ];
            });

        // Órdenes completadas por mes (últimos 6 meses)
        $workOrdersByMonth = WorkOrder::select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('count(*) as count')
            )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                return [
                    'month' => $item->month,
                    'year' => $item->year,
                    'count' => $item->count,
                    'label' => $this->getMonthLabel($item->month),
                ];
            });

        // Top 5 clientes con más órdenes
        $topClients = Client::withCount('workOrders')
            ->orderBy('work_orders_count', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($client) {
                return [
                    'id' => $client->id,
                    'name' => $client->name,
                    'work_orders_count' => $client->work_orders_count,
                ];
            });

        // Órdenes urgentes (pendientes o en progreso con prioridad alta)
        $urgentWorkOrders = WorkOrder::with(['client', 'vehicle'])
            ->whereIn('status', ['pending', 'in_progress'])
            ->where('priority', 'high')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($workOrder) {
                return [
                    'id' => $workOrder->id,
                    'folio' => $workOrder->folio,
                    'client_name' => $workOrder->client->name,
                    'vehicle_info' => $workOrder->vehicle->brand . ' ' . $workOrder->vehicle->model,
                    'status' => $workOrder->status,
                    'priority' => $workOrder->priority,
                    'created_at' => $workOrder->created_at,
                ];
            });

        // Cotizaciones pendientes recientes
        $recentPendingQuotations = Quotation::with(['client', 'clientVehicle'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($quotation) {
                return [
                    'id' => $quotation->id,
                    'folio' => $quotation->folio,
                    'client_name' => $quotation->client->name,
                    'vehicle_info' => $quotation->clientVehicle->brand . ' ' . $quotation->clientVehicle->model,
                    'total' => $quotation->total,
                    'valid_until' => $quotation->valid_until,
                    'created_at' => $quotation->created_at,
                ];
            });

        return Inertia::render('Dashboard', [
            'metrics' => [
                'workOrders' => [
                    'total' => $totalWorkOrders,
                    'active' => $activeWorkOrders,
                    'completed' => $completedWorkOrders,
                    'pending' => $pendingWorkOrders,
                ],
                'quotations' => [
                    'total' => $totalQuotations,
                    'pending' => $pendingQuotations,
                    'approved' => $approvedQuotations,
                    'approval_rate' => $quotationApprovalRate,
                ],
                'clients' => [
                    'total' => $totalClients,
                    'new_this_month' => $newClientsThisMonth,
                ],
                'vehicles' => [
                    'total' => $totalVehicles,
                ],
                'revenue' => [
                    'total' => $totalRevenue,
                    'this_month' => $revenueThisMonth,
                    'last_month' => $revenueLastMonth,
                    'growth' => $revenueGrowth,
                ],
            ],
            'charts' => [
                'workOrdersByStatus' => $workOrdersByStatus,
                'revenueByDay' => $revenueByDay,
                'workOrdersByMonth' => $workOrdersByMonth,
            ],
            'lists' => [
                'topClients' => $topClients,
                'urgentWorkOrders' => $urgentWorkOrders,
                'recentPendingQuotations' => $recentPendingQuotations,
            ],
            'filters' => [
                'period' => $period,
            ],
        ]);
    }

    private function getStatusLabel($status)
    {
        $labels = [
            'pending' => 'Pendiente',
            'in_progress' => 'En Progreso',
            'completed' => 'Completado',
            'cancelled' => 'Cancelado',
        ];
        return $labels[$status] ?? $status;
    }

    private function getMonthLabel($month)
    {
        $months = [
            1 => 'Ene', 2 => 'Feb', 3 => 'Mar', 4 => 'Abr',
            5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Ago',
            9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dic',
        ];
        return $months[$month] ?? $month;
    }
}