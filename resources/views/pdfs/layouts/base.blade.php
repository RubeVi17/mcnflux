<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Documento PDF')</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            padding-right: 7px;
        }

        body {
            padding-top: 20px;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #333;
        }

        .container {
            width: 100%;
            padding: 0 20px;
        }

        /* Header */
        .header {
            padding-bottom: 20px;
            margin-bottom: 20px;
            border-bottom: 2px solid #2563eb;
        }

        .header-row {
            display: table;
            width: 100%;
        }

        .header-col {
            display: table-cell;
            vertical-align: top;
        }

        .logo {
            max-width: 150px;
            height: auto;
        }

        .company-info {
            text-align: left;
        }

        .company-name {
            font-size: 20px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 5px;
        }

        .company-details {
            font-size: 9px;
            color: #666;
            line-height: 1.5;
        }

        .document-info {
            text-align: right;
        }

        .document-title {
            font-size: 18px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 5px;
        }

        .document-folio {
            font-size: 14px;
            font-weight: bold;
            color: #333;
        }

        .document-date {
            font-size: 9px;
            color: #666;
            margin-top: 5px;
        }

        /* Client Info */
        .client-section {
            margin: 20px 0;
            background: #f8f9fa;
            padding: 12px;
            border-radius: 5px;
        }

        .client-title {
            font-size: 12px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 8px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }

        .client-row {
            display: table;
            width: 100%;
            margin-bottom: 5px;
        }

        .client-col {
            display: table-cell;
            width: 50%;
            padding-right: 15px;
        }

        .field-label {
            font-size: 9px;
            color: #666;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .field-value {
            font-size: 11px;
            color: #333;
        }

        /* Table Styles */
        table {
            width: 95%;
            border-collapse: collapse;
            margin: 15px 0;
        }

        table thead {
            background: #2563eb;
            color: white;
        }

        table th {
            padding: 10px 8px;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
        }

        table td {
            padding: 8px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 10px;
        }

        table tbody tr:nth-child(even) {
            background: #f9fafb;
        }

        table tbody tr:hover {
            background: #f3f4f6;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .text-left {
            text-align: left;
        }

        /* Totals Section */
        .totals-section {
            margin-top: 20px;
            float: right;
            width: 300px;
        }

        .totals-row {
            display: table;
            width: 100%;
            padding: 8px 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        .totals-row.final {
            background: #2563eb;
            color: white;
            font-weight: bold;
            font-size: 14px;
            border: none;
        }

        .totals-label {
            display: table-cell;
            width: 60%;
            text-align: left;
        }

        .totals-value {
            display: table-cell;
            width: 40%;
            text-align: right;
        }

        /* Footer */
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 15px 20px;
            border-top: 2px solid #2563eb;
            font-size: 9px;
            color: #666;
            text-align: center;
        }

        .footer-row {
            display: table;
            width: 100%;
        }

        .footer-col {
            display: table-cell;
            width: 33.33%;
        }

        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-in-progress {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-completed {
            background: #d1fae5;
            color: #065f46;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Notes Section */
        .notes-section {
            margin: 20px 0;
            padding: 12px;
            background: #fffbeb;
            border-left: 4px solid #f59e0b;
            border-radius: 4px;
        }

        .notes-title {
            font-size: 10px;
            font-weight: bold;
            color: #92400e;
            margin-bottom: 5px;
        }

        .notes-content {
            font-size: 10px;
            color: #78350f;
            line-height: 1.5;
        }

        /* Utilities */
        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }

        .mb-10 { margin-bottom: 10px; }
        .mb-15 { margin-bottom: 15px; }
        .mb-20 { margin-bottom: 20px; }
        .mt-10 { margin-top: 10px; }
        .mt-15 { margin-top: 15px; }
        .mt-20 { margin-top: 20px; }

        .font-bold { font-weight: 600; }
        .text-sm { font-size: 9px; }
        .text-xs { font-size: 8px; }

        /* ===========================
        PAGE BREAK CONTROLS
        ========================== */
        
        /* Evitar que estos elementos se corten */
        .no-page-break {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        /* Forzar salto de página ANTES del elemento */
        .page-break-before {
            page-break-before: always;
            break-before: always;
        }

        /* Forzar salto de página DESPUÉS del elemento */
        .page-break-after {
            page-break-after: always;
            break-after: always;
        }

        /* Mantener elementos juntos */
        .keep-together {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        /* Evitar page break en secciones importantes */
        .client-section {
            margin: 20px 0;
            background: #f8f9fa;
            padding: 12px;
            border-radius: 5px;
            page-break-inside: avoid; /* ← AGREGAR */
            break-inside: avoid; /* ← AGREGAR */
        }

        /* Evitar que las filas de tabla se corten */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            page-break-inside: auto; /* ← AGREGAR */
        }

        table tr {
            page-break-inside: avoid; /* ← AGREGAR - Evita cortar filas */
            break-inside: avoid; /* ← AGREGAR */
        }

        table thead {
            display: table-header-group; /* ← AGREGAR - Repite header en cada página */
            background: #2563eb;
            color: white;
        }

        table tbody {
            display: table-row-group;
        }

        /* Evitar page break en totales */
        .totals-section {
            margin-top: 20px;
            float: right;
            width: 300px;
            page-break-inside: avoid; /* ← AGREGAR */
            break-inside: avoid; /* ← AGREGAR */
        }

        /* Evitar page break en notas */
        .notes-section {
            margin: 20px 0;
            padding: 12px;
            background: #fffbeb;
            border-left: 4px solid #f59e0b;
            border-radius: 4px;
            page-break-inside: avoid; /* ← AGREGAR */
            break-inside: avoid; /* ← AGREGAR */
        }

        /* Mantener footer en su lugar */
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 15px 20px;
            border-top: 2px solid #2563eb;
            font-size: 9px;
            color: #666;
            text-align: center;
        }

        /* Agregar espacio para el footer fijo */
        body {
            margin-bottom: 60px; /* ← AGREGAR - Espacio para footer */
        }

        /* Huérfanas y viudas (líneas sueltas) */
        p {
            orphans: 3; /* Mínimo 3 líneas al final de la página */
            widows: 3;  /* Mínimo 3 líneas al inicio de la página */
        }
    </style>
    @yield('styles')
</head>
<body>
    <div class="container">
        @yield('content')
    </div>

    @yield('footer')
</body>
</html>