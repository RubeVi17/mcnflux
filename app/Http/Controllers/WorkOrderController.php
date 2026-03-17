<?php

namespace App\Http\Controllers;

use App\Models\WorkOrder;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use App\Http\Resources\MediaResource;
use App\Services\Pdf\PdfManager;
use Inertia\Inertia;

class WorkOrderController extends Controller
{

    public function __construct(
        private PdfManager $pdfManager
    ){

    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $workOrders = WorkOrder::with('client', 'vehicle')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    // Búsqueda por folio completo (OT-2024-00001)
                    if (preg_match('/OT-(\d{4})-(\d{5})/', $search)) {
                        $q->forFolio($search);
                    } 
                    // Búsqueda por año en folio (OT-2024)
                    elseif (preg_match('/OT-(\d{4})/', $search, $matches)) {
                        $year = $matches[1];
                        $q->whereYear('created_at', $year);
                    }
                    // Búsqueda por número parcial o texto
                    else {
                        $q->where(function ($subQ) use ($search) {
                            $subQ->whereHas('client', function ($query) use ($search) {
                                $query->where('name', 'like', '%' . $search . '%');
                            })
                            ->orWhereHas('vehicle', function ($query) use ($search) {
                                $query->where('brand', 'like', '%' . $search . '%')
                                    ->orWhere('model', 'like', '%' . $search . '%')
                                    ->orWhere('plate', 'like', '%' . $search . '%');
                            })
                            ->orWhere('description', 'like', '%' . $search . '%')
                            ->orWhere('folio', 'like', '%' . $search . '%');
                        });
                    }
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(12)
            ->through(fn ($workOrder) => [
                'id' => $workOrder->id,
                'client_name' => $workOrder->client->name,
                'employee_name' => $workOrder->employee ? $workOrder->employee->name : null,
                'vehicle_info' => $workOrder->vehicle ? ($workOrder->vehicle->brand . ' ' . $workOrder->vehicle->model) : 'N/A',
                'description' => $workOrder->description,
                'started_at' => $workOrder->started_at,
                'finished_at' => $workOrder->finished_at,
                'status' => $workOrder->status,
                'priority' => $workOrder->priority,
                'folio' => $workOrder->folio,
            ])
            ->withQueryString();

        return Inertia::render('WorkOrders/Index', [
            'workOrders' => $workOrders,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'client_vehicle_id' => 'required|exists:client_vehicles,id',
            'description' => 'required|string',
        ]);

        $workOrder = WorkOrder::create([
            'client_id' => $request->input('client_id'),
            'client_vehicle_id' => $request->input('client_vehicle_id'),
            'description' => $request->input('description'),
            'mileage' => $request->input('mileage'),
            'full_description' => $request->input('descriptionFull', ''),
        ]);

        return redirect()->route('work-orders.show', $workOrder)->with('flash', [
            'type' => 'success',
            'title' => '¡Orden de Trabajo Creada!',
            'message' => 'La orden de trabajo se ha creado correctamente.',
        ]);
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
    public function show(WorkOrder $workOrder)
    {
        $workOrder->load('client', 'vehicle', 'employee', 'items.productVariant', 'media');
        $photos = MediaResource::collection($workOrder->getMedia('work_order_photos'));
        return Inertia::render('WorkOrders/Show', [
            'workOrder' => $workOrder,
            'photos' => $photos
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WorkOrder $workOrder)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WorkOrder $workOrder)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WorkOrder $workOrder)
    {
        //
    }

    public function addEmployee(Request $request, WorkOrder $workOrder)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
        ]);

        if($workOrder->status !== 'pending') {
            return back()->with('flash', ['type' => 'error','title' => 'Error','message' => 'Solo se pueden asignar empleados a órdenes de trabajo en estado pendiente']);
        }

        if ($workOrder->employee_id) {
            return back()->with('flash', ['type' => 'error','title' => 'Error','message' => 'Esta orden de trabajo ya tiene un empleado asignado']);
        }

        $workOrder->employee_id = $request->input('employee_id');
        $workOrder->save();

        return back()->with('flash', ['type' => 'success','title' => 'Éxito','message' => 'Empleado asignado correctamente']);
    }

    public function addItem(Request $request, WorkOrder $workOrder)
    {
        $request->validate([
            'product_variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|numeric|min:0',
            'unit_cost' => 'required|numeric|min:0',
        ]);

        if($workOrder->status === 'cancelled') {
            return back()->with('flash', ['type' => 'error','title' => 'Error','message' => 'No se pueden agregar items a órdenes de trabajo canceladas']);
        }

        $productVariant = ProductVariant::find($request->input('product_variant_id'));

        $workOrder->items()->create([
            'product_variant_id' => $request->input('product_variant_id'),
            'quantity' => $request->input('quantity'),
            'unit_cost' => $request->input('unit_cost') > 0 ? $request->input('unit_cost') : $productVariant->cost,
            'unit_price' => $productVariant->price,
            'type' => $productVariant->is_service ? 'service' : 'part',
        ]);

        return back()->with('flash', ['type' => 'success','title' => 'Éxito','message' => 'Item agregado correctamente']);
    }

    public function addDiagnosis(Request $request, WorkOrder $workOrder)
    {
        $request->validate([
            'diagnosis' => 'required|string',
        ]);

        if($workOrder->status === 'cancelled') {
            return back()->with('flash', ['type' => 'error','title' => 'Error','message' => 'No se pueden agregar diagnósticos a órdenes de trabajo canceladas']);
        }

        $workOrder->diagnosis = $request->input('diagnosis');
        $workOrder->save();

        return back()->with('flash', ['type' => 'success','title' => 'Éxito','message' => 'Diagnóstico agregado correctamente']);
    }

    public function addPhoto(Request $request, WorkOrder $workOrder)
    {
        $request->validate([
            'photos' => 'required|array|min:1',
            'photos.*.file' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120', // 5MB
            'photos.*.type' => 'required|in:before,during,after',
        ], [
            'photos.required' => 'Debes seleccionar al menos una foto',
            'photos.min' => 'Debes seleccionar al menos una foto',
            'photos.*.file.required' => 'Cada elemento debe contener un archivo',
            'photos.*.file.image' => 'El archivo debe ser una imagen',
            'photos.*.file.mimes' => 'Solo se permiten imágenes JPG, PNG o WebP',
            'photos.*.file.max' => 'La imagen no puede pesar más de 5MB',
            'photos.*.type.required' => 'Debes especificar el tipo de foto',
            'photos.*.type.in' => 'El tipo de foto debe ser: before, during o after',
        ]);

        try {
            $uploadedCount = 0;

            foreach ($request->photos as $photoData) {
                $type = $photoData['type'];

                // Subir a la colección 'work_order_photos' con custom property 'type'
                $workOrder->addMedia($photoData['file'])
                    ->withCustomProperties([
                        'type' => $type,
                        'uploaded_by' => auth()->id(),
                        'uploaded_at' => now()->toISOString(),
                    ])
                    ->toMediaCollection('work_order_photos');

                $uploadedCount++;
            }

            return redirect()->back()->with([
                'flash' => [
                    'type' => 'success',
                    'title' => '¡Fotos Subidas!',
                    'message' => "Se subieron {$uploadedCount} foto(s) correctamente",
                ]
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with([
                'flash' => [
                    'type' => 'error',
                    'title' => 'Error al Subir Fotos',
                    'message' => 'Ocurrió un error al subir las fotos. Intenta de nuevo.',
                ]
            ])->withInput();
        }
    }

    public function startOrder(Request $request, WorkOrder $workOrder)
    {
        if ($workOrder->status !== 'pending') {
            return back()->with('flash', ['type' => 'error','title' => 'Error','message' => 'Solo se pueden iniciar órdenes de trabajo en estado pendiente']);
        }

        if($workOrder->employee_id === null) {
            return back()->with('flash', ['type' => 'error','title' => 'Error','message' => 'Debe asignar un empleado antes de iniciar la orden de trabajo']);
        }

        $workOrder->status = 'in_progress';
        $workOrder->started_at = now();
        $workOrder->save();

        return back()->with('flash', ['type' => 'success','title' => 'Éxito','message' => 'Orden de trabajo iniciada correctamente']);
    }

    public function finishOrder(Request $request, WorkOrder $workOrder)
    {
        if ($workOrder->status !== 'in_progress') {
            return back()->with('flash', ['type' => 'error','title' => 'Error','message' => 'Solo se pueden finalizar órdenes de trabajo en estado en progreso']);
        }

        $workOrder->status = 'completed';
        $workOrder->finished_at = now();
        $workOrder->save();

        return back()->with('flash', ['type' => 'success','title' => 'Éxito','message' => 'Orden de trabajo finalizada correctamente']);
    }

    public function cancelOrder(Request $request, WorkOrder $workOrder)
    {
        if ($workOrder->status === 'completed') {
            return back()->with('flash', ['type' => 'error','title' => 'Error','message' => 'No se pueden cancelar órdenes de trabajo finalizadas']);
        }

        $workOrder->status = 'cancelled';
        $workOrder->save();

        return back()->with('flash', ['type' => 'success','title' => 'Éxito','message' => 'Orden de trabajo cancelada correctamente']);
    }

    public function updatePriority(Request $request, WorkOrder $workOrder)
    {
        $request->validate([
            'priority' => 'required|in:low,normal,high,urgent',
        ]);

        if ($workOrder->status === 'cancelled') {
            return back()->with('flash', ['type' => 'error','title' => 'Error','message' => 'No se pueden cambiar la prioridad de órdenes de trabajo canceladas']);
        }

        $workOrder->priority = $request->input('priority');
        $workOrder->save();

        return back()->with('flash', ['type' => 'success','title' => 'Éxito','message' => 'Prioridad actualizada correctamente']);
    }

    public function pdf(WorkOrder $workOrder, string $action = 'stream')
    {
        try {
            $pdf = $this->pdfManager->generate('workOrder', $workOrder->id);

            return $action === 'download' ? $pdf->download() : $pdf->stream();
        } catch (\Exception $e) {
            report($e);
            abort(500, 'Error al generar el PDF de la orden de trabajo');
        }
    }


}
