@extends('pdfs.layouts.base')

@section('title', 'Orden de Trabajo #' . $workOrder->folio)

@section('styles')
<style>
    /* Estilos específicos para orden de trabajo horizontal */
    .two-column-layout {
        display: table;
        width: 100%;
        margin-bottom: 15px;
    }
    
    .column {
        display: table-cell;
        width: 50%;
        padding-right: 10px;
        vertical-align: top;
    }
    
    .column:last-child {
        padding-right: 0;
        padding-left: 10px;
    }
    
    .info-grid {
        display: table;
        width: 100%;
        margin-bottom: 5px;
    }
    
    .info-row {
        display: table-row;
    }
    
    .info-label {
        display: table-cell;
        width: 30%;
        font-size: 9px;
        color: #666;
        padding: 3px 5px;
    }
    
    .info-value {
        display: table-cell;
        width: 70%;
        font-size: 10px;
        color: #333;
        padding: 3px 5px;
    }
    
    .section-box {
        border: 1px solid #e5e7eb;
        border-radius: 5px;
        padding: 10px;
        margin-bottom: 10px;
        background: #f9fafb;
        margin-right: 35px;
    }
    
    .section-header {
        font-size: 11px;
        font-weight: bold;
        color: #2563eb;
        margin-bottom: 8px;
        padding-bottom: 5px;
        border-bottom: 2px solid #2563eb;
    }
    
    .observations-box {
        min-height: 60px;
        border: 1px solid #ddd;
        border-radius: 3px;
        padding: 8px;
        background: white;
        font-size: 9px;
        line-height: 1.4;
    }
    
    .signature-box {
        text-align: center;
        border-top: 1px solid #333;
        padding-top: 5px;
        margin-top: 40px;
    }
</style>
@endsection

@section('content')
    <!-- Header -->
    <div class="header">
        <div class="header-row">
            <div class="header-col" style="width: 25%;">
                @if(file_exists($company['logo']))
                    <img src="{{ $company['logo'] }}" alt="Logo" class="logo">
                @else
                    <div class="company-name">{{ $company['name'] }}</div>
                @endif
            </div>
            <div class="header-col" style="width: 45%;">
                <div class="company-info">
                    <div class="company-name" style="font-size: 16px;">{{ $company['name'] }}</div>
                    <div class="company-details">
                        {{ $company['address'] }}<br>
                        Tel: {{ $company['phone'] }} | Email: {{ $company['email'] }}
                    </div>
                </div>
            </div>
            <div class="header-col" style="width: 30%;">
                <div class="document-info">
                    <div class="document-title">ORDEN DE TRABAJO</div>
                    <div class="document-folio">{{ $workOrder->folio }}</div>
                    <div class="document-date">
                        Fecha: {{ $workOrder->created_at->format('d/m/Y') }}
                        @if($workOrder->started_at)
                        <br>Iniciada: {{ \Carbon\Carbon::parse($workOrder->started_at)->format('d/m/Y') }}
                        @endif
                    </div>
                    <div style="margin-top: 5px;">
                        <span class="status-badge 
                            {{ $workOrder->status === 'pending' ? 'status-pending' : '' }}
                            {{ $workOrder->status === 'in_progress' ? 'status-in-progress' : '' }}
                            {{ $workOrder->status === 'completed' ? 'status-completed' : '' }}
                            {{ $workOrder->status === 'cancelled' ? 'status-cancelled' : '' }}
                        ">
                            {{ strtoupper($workOrder->status) }}
                        </span>
                        @if($workOrder->priority === 'high')
                        <span class="status-badge" style="background: #fee2e2; color: #991b1b; margin-left: 5px;">
                            URGENTE
                        </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dos columnas: Cliente/Vehículo y Técnico/Fechas -->
    <div class="two-column-layout">
        <!-- Columna Izquierda: Cliente y Vehículo -->
        <div class="column">
            <!-- Cliente -->
            <div class="section-box">
                <div class="section-header">DATOS DEL CLIENTE</div>
                <div class="info-grid">
                    <div class="info-row">
                        <div class="info-label">Nombre:</div>
                        <div class="info-value">{{ $workOrder->client->name }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Teléfono:</div>
                        <div class="info-value">{{ $workOrder->client->phone }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Columna Derecha: Técnico y Fechas -->
        <div class="column">

            <!-- Vehículo -->
            <div class="section-box">
                <div class="section-header">DATOS DEL VEHÍCULO</div>
                <div class="info-grid">
                    <div class="info-row">
                        <div class="info-label">Marca/Modelo:</div>
                        <div class="info-value">{{ $workOrder->vehicle->brand }} {{ $workOrder->vehicle->model }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Año:</div>
                        <div class="info-value">{{ $workOrder->vehicle->year }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Placas:</div>
                        <div class="info-value">{{ $workOrder->vehicle->plate }}</div>
                    </div>
                    @if($workOrder->vehicle->vin)
                    <div class="info-row">
                        <div class="info-label">VIN:</div>
                        <div class="info-value">{{ $workOrder->vehicle->vin }}</div>
                    </div>
                    @endif
                    @if($workOrder->vehicle->color)
                    <div class="info-row">
                        <div class="info-label">Color:</div>
                        <div class="info-value">{{ $workOrder->vehicle->color }}</div>
                    </div>
                    @endif
                    @if($workOrder->vehicle->mileage)
                    <div class="info-row">
                        <div class="info-label">Kilometraje:</div>
                        <div class="info-value">{{ number_format($workOrder->vehicle->mileage) }} km</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Descripción del Trabajo -->
    <div class="section-box">
        <div class="section-header">DESCRIPCIÓN DEL TRABAJO SOLICITADO</div>
        <div class="observations-box">
            {{ $workOrder->full_description ?? $workOrder->description ?: 'No se proporcionó una descripción detallada.' }}
        </div>
    </div>

    <!-- Items/Servicios -->
    @if($workOrder->items && $workOrder->items->count() > 0)
    <div style="margin-bottom: 10px; margin-right: 35px;">
        <div class="section-header">SERVICIOS Y REPUESTOS</div>
        <table style="margin: 0;">
            <thead>
                <tr>
                    <th style="width: 8%;">TIPO</th>
                    <th style="width: 50%;">DESCRIPCIÓN</th>
                    <th class="text-center" style="width: 12%;">CANTIDAD</th>
                    <th class="text-right" style="width: 15%;">PRECIO UNIT.</th>
                    <th class="text-right" style="width: 15%;">SUBTOTAL</th>
                </tr>
            </thead>
            <tbody>
                @foreach($workOrder->items as $item)
                <tr>
                    <td>
                        <span class="status-badge {{ $item->type === 'service' ? 'status-in-progress' : 'status-completed' }}" style="font-size: 7px; padding: 2px 5px;">
                            {{ $item->type === 'service' ? 'SERVICIO' : 'REPUESTO' }}
                        </span>
                    </td>
                    <td>
                        <strong style="font-size: 9px;">{{ $item->productVariant->name }}</strong>
                        @if($item->productVariant->sku)
                        <br><span style="font-size: 8px; color: #666;">SKU: {{ $item->productVariant->sku }}</span>
                        @endif
                        @if($item->description)
                        <br><span style="font-size: 8px; color: #666;">{{ $item->description }}</span>
                        @endif
                    </td>
                    <td class="text-center" style="font-size: 9px;">{{ number_format($item->quantity, 2) }}</td>
                    <td class="text-right" style="font-size: 9px;">${{ number_format($item->unit_price, 2) }}</td>
                    <td class="text-right" style="font-size: 9px; font-weight: bold;">${{ number_format($item->quantity * $item->unit_price, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Observaciones y Diagnóstico -->
    <div class="two-column-layout">
        <div class="column">
            <div class="section-box">
                <div class="section-header">OBSERVACIONES DEL TÉCNICO</div>
                <div class="observations-box" style="min-height: 50px;">
                    {{ $workOrder->notes ?: '' }}
                </div>
            </div>
        </div>
        <div class="column">
            <div class="section-box">
                <div class="section-header">DIAGNÓSTICO</div>
                <div class="observations-box" style="min-height: 50px;">
                    {{ $workOrder->diagnosis ?: '' }}
                </div>
            </div>
        </div>
    </div>

    <!-- Firmas -->
    <div class="two-column-layout" style="margin-top: 30px;">
        <div class="column">
            <div class="signature-box">
                <div class="field-label">FIRMA DEL CLIENTE</div>
                <div style="font-size: 8px; color: #666; margin-top: 3px;">
                    {{ $workOrder->client->name }}
                </div>
            </div>
        </div>
        <div class="column">
            <div class="signature-box">
                <div class="field-label">FIRMA DEL TÉCNICO</div>
                <div style="font-size: 8px; color: #666; margin-top: 3px;">
                    {{ $workOrder->employee?->name ?: '____________________' }}
                </div>
            </div>
        </div>
    </div>
@endsection

@section('footer')
    <div class="footer">
        <div class="footer-row">
            <div class="footer-col text-left">
                Generado: {{ $generatedAt->format('d/m/Y H:i') }}
            </div>
            <div class="footer-col text-center">
                {{ $company['name'] }} - {{ $company['phone'] }}
            </div>
            <div class="footer-col text-right">
                {{ $workOrder->folio }}
            </div>
        </div>
    </div>
@endsection