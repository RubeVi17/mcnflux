<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use App\Models\WorkOrder;
use Illuminate\Http\Request;
use App\Services\Pdf\PdfManager;
use Inertia\Inertia;
use App\Http\Resources\QuotationResource;

class QuotationController extends Controller
{

    public function __construct(
        private PdfManager $pdfManager
    ){

    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $search = request()->input('search', '');
        $quotations = Quotation::with('workOrder', 'client')
            ->orderBy('id', 'desc')
            ->whereHas('workOrder', function ($query) use ($search) {
                $query->where('folio', 'like', '%' . $search . '%');
            })
            ->orWhereHas('client', function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->orWhere('folio', 'like', '%' . $search . '%')
            ->paginate(10)
            ->through(fn ($quotation) => [
                'id' => $quotation->id,
                'folio' => $quotation->folio,
                'client_name' => $quotation->client ? $quotation->client->name : 'N/A',
                'order_folio' => $quotation->workOrder ? $quotation->workOrder->folio : 'N/A',
                'total' => $quotation->total,
            ])
            ->withQueryString();

        return Inertia::render('Quotations/Index', [
            'quotations' => $quotations,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $workOrderId = $request->query('work_order_id');

        if (!$workOrderId) {
            return redirect()->route('work-orders.index')->with([
                'flash' => [
                    'type' => 'danger',
                    'title' => 'Error',
                    'message' => 'Debes seleccionar una orden de trabajo',
                ]
            ]);
        }

        $workOrder = WorkOrder::with([
            'client',
            'vehicle',
            'items.productVariant',
        ])->findOrFail($workOrderId);

        // Transformar items de la orden de trabajo para la cotización
        $items = $workOrder->items->map(function ($item) {
            return [
                'product_variant_id' => $item->product_variant_id,
                'sku' => $item->productVariant->sku,
                'name' => $item->productVariant->name,
                'description' => $item->productVariant->description,
                'quantity' => $item->quantity,
                'unity_code' => $item->productVariant->unity_code,
                'unity_name' => $item->productVariant->unity_name,
                'unit_price' => $item->productVariant->price,
                'subtotal' => $item->quantity * $item->productVariant->price,
            ];
        });

        return Inertia::render('Quotations/Create', [
            'workOrder' => [
                'id' => $workOrder->id,
                'folio' => $workOrder->folio,
                'description' => $workOrder->description,
                'client' => [
                    'id' => $workOrder->client->id,
                    'name' => $workOrder->client->name,
                    'email' => $workOrder->client->email,
                    'phone' => $workOrder->client->phone,
                ],
                'vehicle' => [
                    'id' => $workOrder->vehicle->id,
                    'brand' => $workOrder->vehicle->brand,
                    'model' => $workOrder->vehicle->model,
                    'year' => $workOrder->vehicle->year,
                    'plate' => $workOrder->vehicle->plate,
                ],
            ],
            'initialItems' => $items,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'work_order_id' => 'exists:work_orders,id',
            'items' => 'required|array|min:1',
            'items.*.product_variant_id' => 'required|exists:product_variants,id',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $quotation = Quotation::create([
            'work_order_id' => $request->input('work_order_id') ?? null,
            'client_id' => $request->input('client_id') ?? null,
            'client_vehicle_id' => $request->input('client_vehicle_id') ?? null,
            'notes' => $request->input('notes') ?? null,
            'valid_until' => $request->input('valid_until') ?? null,
            'created_by' => auth()->id(),
            'total' => 0,
        ]);

        foreach ($request->input('items') as $item) {
            $quotation->items()->create([
                'product_variant_id' => $item['product_variant_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'description' => $item['description'] ?? null,
                'subtotal' => $item['quantity'] * $item['unit_price'],
                'discount' => $item['discount'] ?? 0,
                'taxes' => $item['taxes'] ?? 0,
                'total' => ($item['quantity'] * $item['unit_price']) - ($item['discount'] ?? 0) + ($item['taxes'] ?? 0),
            ]);
        }

        $quotation->update([
            'total' => $quotation->items()->sum('total'),
        ]);

        return redirect()->route('quotations.show', $quotation)->with([
            'flash' => [
                'type' => 'success',
                'title' => 'Cotización creada',
                'message' => 'La cotización ha sido creada exitosamente',
            ]
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Quotation $quotation)
    {
        $quotation->load([
            'workOrder',
            'client',
            'clientVehicle',
            'items.productVariant',
            'createdBy',
        ]);

        return Inertia::render('Quotations/Show', [
            'quotation' => new QuotationResource($quotation),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Quotation $quotation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Quotation $quotation)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Quotation $quotation)
    {
        //
    }

    public function approve(Quotation $quotation)
    {
        if ($quotation->status !== 'pending') {
            return back()->with([
                'flash' => [
                    'type' => 'danger',
                    'title' => 'Error',
                    'message' => 'Solo las cotizaciones pendientes pueden ser aprobadas',
                ]
            ]);
        }

        $quotation->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        return back()->with([
            'flash' => [
                'type' => 'success',
                'title' => 'Cotización aprobada!',
                'message' => 'La cotización ha sido aprobada exitosamente',
            ]
        ]);
    }
    
    public function pdf(Quotation $quotation, string $action = 'stream')
    {
        try {
            $pdf = $this->pdfManager->generate('quotation', $quotation->id);

            return $action === 'download' ? $pdf->download() : $pdf->stream();
        } catch (\Exception $e) {
            report($e);
            abort(500, 'Error al generar el PDF de la cotización');
        }
    }
}
