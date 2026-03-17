@extends('pdfs.layouts.base')

@section('title', 'Cotización #' . $quotation->folio)

@section('content')
    <!-- Header -->
    <div class="header no-page-break">
        <div class="header-row">
            <div class="header-col" style="width: 20%;">
                @if(file_exists($company['logo']))
                    <img src="{{ $company['logo'] }}" alt="Logo" class="logo">
                @else
                    <div class="company-name">{{ $company['name'] }}</div>
                @endif
            </div>
            <div class="header-col" style="width: 20%;">
                <div class="company-info">
                    <div class="company-details">
                        {{ $company['address'] }}<br>
                        Tel: {{ $company['phone'] }}<br>
                        Email: {{ $company['email'] }}<br>
                        RFC: {{ $company['rfc'] }}
                    </div>
                </div>
            </div>
            <div class="header-col" style="width: 20%;">
                <div class="document-info">
                    <div class="document-title">COTIZACIÓN</div>
                    <div class="document-folio">{{ $quotation->folio }}</div>
                    <div class="document-date">
                        Fecha: {{ $quotation->created_at->format('d/m/Y') }}<br>
                        Válida hasta: {{ $quotation->valid_until->format('d/m/Y') }}
                    </div>
                    @if(!$validity['is_expired'] && $validity['days_remaining'] > 0)
                    <div style="margin-top: 5px; font-size: 8px; color: #059669;">
                        Válida por {{ $validity['days_remaining'] }} día{{ $validity['days_remaining'] != 1 ? 's' : '' }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Client Information -->
    <div class="client-section no-page-break">
        <div class="client-title">DATOS DEL CLIENTE</div>
        <div class="client-row">
            <div class="client-col">
                <div class="field-label">Cliente: {{ $quotation->client->id }}</div>
                <div class="field-value">{{ $quotation->client->name }}</div>
            </div>
            <div class="client-col">
                <div class="field-label">Teléfono</div>
                <div class="field-value">{{ $quotation->client->phone }}</div>
            </div>
            <div class="client-col">
                <div class="field-label">Orden de Trabajo</div>
                <div class="field-value">{{ $quotation->workOrder->folio }}</div>
            </div>
        </div>
        <div class="client-row">
            <div class="client-col">
                <div class="field-label">Direccion</div>
                <div class="field-value">{{ $quotation->client->address }}</div>
            </div>
        </div>
    </div>

    <!-- Items Table -->
    <div style="margin-bottom: 15px; padding-right: 50px;" class="no-page-break">
        <div class="client-title" style="margin-bottom: 8px;">CONCEPTOS</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 10%;">TIPO</th>
                    <th style="width: 50%;">DESCRIPCIÓN</th>
                    <th class="text-center" style="width: 12%;">CANTIDAD</th>
                    <th class="text-right" style="width: 14%;">PRECIO UNIT.</th>
                    <th class="text-right" style="width: 14%;">SUBTOTAL</th>
                </tr>
            </thead>
            <tbody>
                @foreach($quotation->items as $index => $item)
                <tr class="no-page-break">
                    <td>
                        <span class="status-badge {{ $item->type === 'service' ? 'status-in-progress' : 'status-completed' }}" style="font-size: 8px; padding: 2px 6px;">
                            {{ $item->type === 'service' ? 'SERVICIO' : 'REPUESTO' }}
                        </span>
                    </td>
                    <td>
                        <strong style="font-size: 10px;">{{ $item->productVariant->name }}</strong>
                        @if($item->description)
                        <br><span style="font-size: 10px; color: #666;">{{ $item->description }}</span>
                        @endif
                        @if($item->productVariant->sku)
                        <br><span style="font-size: 8px; color: #666;">SKU: {{ $item->productVariant->sku }}</span>
                        @endif
                    </td>
                    <td class="text-center">{{ number_format($item->quantity, 2) }}</td>
                    <td class="text-right">${{ number_format($item->unit_price, 2) }}</td>
                    <td class="text-right" style="font-weight: bold;">${{ number_format($item->subtotal, 2) }}</td>
                </tr>
                
                {{-- Agregar un salto de página cada 15 items para evitar desbordes --}}
                @if(($index + 1) % 15 === 0 && $index + 1 < count($quotation->items))
                <tr style="page-break-after: always;">
                    <td colspan="5" style="border: none; padding: 0; height: 0;"></td>
                </tr>
                @endif
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Totals -->
    <div class="keep-together" style="clear: both; margin-top: 15px;">
        <div style="float: right; width: 280px; padding-right: 45px;">
            <table style="width: 100%; margin: 0;">
                <tr>
                    <td style="text-align: right; padding: 5px; border: none;">Subtotal:</td>
                    <td style="text-align: right; padding: 5px; border: none; font-weight: bold;">${{ number_format($quotation->subtotal, 2) }}</td>
                </tr>
                <tr>
                    <td style="text-align: right; padding: 5px; border: none;">IVA (16%):</td>
                    <td style="text-align: right; padding: 5px; border: none; font-weight: bold;">${{ number_format($quotation->tax, 2) }}</td>
                </tr>
                @if($quotation->discount > 0)
                <tr>
                    <td style="text-align: right; padding: 5px; border: none;">Descuento:</td>
                    <td style="text-align: right; padding: 5px; border: none; font-weight: bold; color: #dc2626;">-${{ number_format($quotation->discount, 2) }}</td>
                </tr>
                @endif
                <tr style="background: #2563eb; color: white;">
                    <td style="text-align: right; padding: 8px; font-size: 12px; font-weight: bold; border: none;">TOTAL:</td>
                    <td style="text-align: right; padding: 8px; font-size: 14px; font-weight: bold; border: none;">${{ number_format($quotation->total, 2) }}</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Terms and Conditions -->
    <div class="keep-together" style="clear: both; margin-top: 80px; padding: 10px; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 3px;">
        <div style="font-size: 9px; font-weight: bold; margin-bottom: 5px; color: #374151;">TÉRMINOS Y CONDICIONES:</div>
        <div style="font-size: 8px; color: #6b7280; line-height: 1.5;">
            • Esta cotización tiene una validez de {{ $validity['days_remaining'] }} días a partir de la fecha de emisión.<br>
            • Los precios están expresados en pesos mexicanos (MXN) e incluyen IVA.<br>
            • El tiempo de entrega puede variar según disponibilidad de refacciones.<br>
            • Se requiere autorización escrita del cliente para iniciar los trabajos.<br>
            • Los trabajos cuentan con garantía según los términos establecidos por el taller.
        </div>
    </div>

    @if($quotation->notes)
    <!-- Notes -->
    <div class="keep-together" style="margin-top: 15px; padding: 10px; background: #fffbeb; border-left: 3px solid #f59e0b; border-radius: 3px;">
        <div style="font-size: 9px; font-weight: bold; color: #92400e; margin-bottom: 5px;">NOTAS ADICIONALES:</div>
        <div style="font-size: 8px; color: #78350f; line-height: 1.5;">{{ $quotation->notes }}</div>
    </div>
    @endif

    <!-- Acceptance -->
    <div class="keep-together" style="margin-top: 40px; clear: both;">
        <div class="client-row">
            <div class="client-col" style="text-align: center; border-top: 1px solid #333; padding-top: 5px;">
                <div class="field-label">NOMBRE Y FIRMA DEL CLIENTE</div>
                <div style="margin-top: 3px; font-size: 7px; color: #666;">ACEPTO LOS TÉRMINOS Y CONDICIONES</div>
            </div>
            <div class="client-col" style="text-align: center; border-top: 1px solid #333; padding-top: 5px;">
                <div class="field-label">FECHA DE ACEPTACIÓN</div>
            </div>
        </div>
    </div>
@endsection

@section('footer')
    <div class="footer">
        <div class="footer-row">
            <div class="footer-col text-left">
                {{ $generatedAt->format('d/m/Y H:i') }}
            </div>
            <div class="footer-col text-center">
                {{ $company['name'] }}
            </div>
            <div class="footer-col text-right">
                {{ $quotation->folio }}
            </div>
        </div>
    </div>
@endsection