<?php

namespace App\Http\Controllers;

use App\Models\ClientVehicle;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ClientVehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $vehicles = ClientVehicle::with('client')
            ->orderBy('id', 'desc')
            ->whereHas('client', function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->orWhere('plate', 'like', '%' . $search . '%')
            ->orWhere('brand', 'like', '%' . $search . '%')
            ->orWhere('model', 'like', '%' . $search . '%')
            ->paginate(10)
            ->through(fn ($clientVehicle) => [
                'id' => $clientVehicle->id,
                'client_name' => $clientVehicle->client->name,
                'vehicle_name' => $clientVehicle->vehicle_name,
                'plate' => $clientVehicle->plate,
            ])
            ->withQueryString();

        return inertia('Vehicles/Index', [
            'vehicles' => $vehicles,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ClientVehicle $clientVehicle)
    {
        $clientVehicle->load([
            'client',
            'workOrders' => function ($query) {
                $query->with(['employee', 'items.productVariant'])
                    ->orderBy('created_at', 'desc')
                    ->limit(10);
            },
            'workOrders.quotations',
        ]);

        // Estadísticas del vehículo
        $stats = [
            'total_work_orders' => $clientVehicle->workOrders()->count(),
            'pending_work_orders' => $clientVehicle->workOrders()->whereIn('status', ['pending', 'in_progress'])->count(),
            'completed_work_orders' => $clientVehicle->workOrders()->where('status', 'completed')->count(),
            'total_spent' => $clientVehicle->workOrders()
                ->join('quotations', 'work_orders.id', '=', 'quotations.work_order_id')
                ->where('quotations.status', 'approved')
                ->sum('quotations.total'),
            'last_service_date' => $clientVehicle->workOrders()
                ->where('status', 'completed')
                ->max('finished_at'),
        ];

        // Historial de servicios (últimas 10 órdenes)
        $workOrdersHistory = $clientVehicle->workOrders()
            ->with(['employee', 'items.productVariant'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($workOrder) {
                return [
                    'id' => $workOrder->id,
                    'folio' => $workOrder->folio,
                    'description' => $workOrder->description,
                    'status' => $workOrder->status,
                    'priority' => $workOrder->priority,
                    'started_at' => $workOrder->started_at,
                    'finished_at' => $workOrder->finished_at,
                    'created_at' => $workOrder->created_at,
                    'assigned_to' => $workOrder->employee ? [
                        'id' => $workOrder->employee->id,
                        'name' => $workOrder->employee->name,
                    ] : null,
                    'items_count' => $workOrder->items->count(),
                ];
            });

        return Inertia::render('Vehicles/Show', [
            'vehicle' => [
                'id' => $clientVehicle->id,
                'brand' => $clientVehicle->brand,
                'model' => $clientVehicle->model,
                'year' => $clientVehicle->year,
                'plate' => $clientVehicle->plate,
                'vin' => $clientVehicle->vin,
                'color' => $clientVehicle->color,
                'mileage' => $clientVehicle->mileage,
                'engine' => $clientVehicle->engine,
                'transmission' => $clientVehicle->transmission,
                'fuel_type' => $clientVehicle->fuel_type,
                'notes' => $clientVehicle->notes,
                'status' => $clientVehicle->status,
                'created_at' => $clientVehicle->created_at,
                'updated_at' => $clientVehicle->updated_at,
                'client' => [
                    'id' => $clientVehicle->client->id,
                    'name' => $clientVehicle->client->name,
                    'email' => $clientVehicle->client->email,
                    'phone' => $clientVehicle->client->phone,
                ],
            ],
            'stats' => $stats,
            'workOrdersHistory' => $workOrdersHistory,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ClientVehicle $clientVehicle)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ClientVehicle $clientVehicle)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ClientVehicle $clientVehicle)
    {
        //
    }
}
