<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ClientVehicle;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $clients = Client::orderBy('id', 'desc')
            ->where('name', 'like', '%' . $search . '%')
            ->orWhere('phone', 'like', '%' . $search . '%')
            ->orWhere('id', 'like', '%' . $search . '%')
            ->paginate(10)
            ->through(fn ($client) => [
                'id' => $client->id,
                'name' => $client->name,
                'email' => $client->email,
                'phone' => $client->phone,
            ])
            ->withQueryString();

        return inertia('Clients/Index', [
            'clients' => $clients,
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
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $client = Client::where('email', $request->email)->orWhere('phone', $request->phone)->first();
        if ($client) {
            return back()->with('flash', ['type' => 'error','title' => 'Error','message' => 'Ya existe un cliente con el mismo correo electrónico o teléfono']);
        }
        
        Client::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return back()->with('flash', ['type' => 'success','title' => 'Éxito','message' => 'Cliente registrado exitosamente']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client)
    {
        $client->load('vehicles');
        return inertia('Clients/Show', [
            'client' => $client
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Client $client)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        //
    }

    public function storeVehicle(Request $request, Client $client)
    {
        $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'color' => 'nullable|string|max:255',
            'plate' => 'nullable|string|max:20',
            'vin' => 'nullable|string|max:255',
            'mileage' => 'nullable|integer|min:0',
        ]);

        $client->vehicles()->create([
            'brand' => $request->brand,
            'model' => $request->model,
            'year' => $request->year,
            'color' => $request->color,
            'plate' => $request->plate,
            'vin' => $request->vin,
            'mileage' => $request->mileage,
        ]);

        return back()->with('flash', ['type' => 'success','title' => 'Éxito','message' => 'Vehículo agregado exitosamente']);
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        $limit = $request->input('limit', 50);

        if (!$query || strlen($query) < 2) {
            return response()->json(['clients' => []]);
        }

        $clients = Client::where('name', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->orWhere('phone', 'like', "%{$query}%")
            ->orWhere('id', 'like', "%{$query}%")
            ->select('id', 'name', 'email', 'phone')
            ->limit($limit)
            ->get();

        return response()->json(['clients' => $clients]);
    }

    public function searchVehicles(Request $request, Client $client)
    {
        $query = $request->input('q');
        $limit = $request->input('limit', 50);

        $vehicles = ClientVehicle::where('client_id', $client->id)
            ->when($query, function ($builder) use ($query) {
                $builder->where(function ($q) use ($query) {
                    $q->where('brand', 'like', "%{$query}%")
                    ->orWhere('model', 'like', "%{$query}%")
                    ->orWhere('plate', 'like', "%{$query}%")
                    ->orWhere('vin', 'like', "%{$query}%");
                });
            })
            ->select('id', 'client_id', 'brand', 'model', 'color','year', 'plate')
            ->limit($limit)
            ->get();

        return response()->json(['vehicles' => $vehicles]);
    }
}
