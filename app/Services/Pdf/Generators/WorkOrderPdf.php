<?php

namespace App\Services\Pdf\Generators;

use App\Models\WorkOrder;
use App\Services\Pdf\Abstracts\BasePdf;

class WorkOrderPdf extends BasePdf
{
    /**
     * Configuración específica para orden de trabajo (horizontal)
     */
    protected array $config = [
        'orientation' => 'landscape', // ← HORIZONTAL
        'paper_size' => 'letter',
        'margin' => [
            'top' => 10,
            'right' => 10,
            'bottom' => 10,
            'left' => 10,
        ],
    ];

    /**
     * Genera el PDF de la orden de trabajo
     */
    public function generate(int $id): self
    {
        $this->data = $this->fetchData($id);
        $this->filename = "OrdenTrabajo_{$this->data['workOrder']->folio}.pdf";
        $this->build();
        return $this;
    }

    /**
     * Obtiene los datos de la orden de trabajo
     */
    protected function fetchData(int $id): array
    {
        $workOrder = WorkOrder::with([
            'client',
            'vehicle',
            'items.productVariant',
            'employee',
        ])->findOrFail($id);

        return [
            'workOrder' => $workOrder,
            'company' => $this->getCompanyInfo(),
            'generatedAt' => now(),
        ];
    }

    /**
     * Retorna el nombre de la vista
     */
    protected function getView(): string
    {
        return 'pdfs.work-order';
    }

    /**
     * Obtiene la información de la empresa
     */
    private function getCompanyInfo(): array
    {
        return [
            'name' => config('pdf.company.name', 'MECHANIFLUX'),
            'address' => config('pdf.company.address', 'Dirección de la empresa'),
            'phone' => config('pdf.company.phone', '(000) 000-0000'),
            'email' => config('pdf.company.email', 'contacto@mechaniflux.com'),
            'rfc' => config('pdf.company.rfc', 'RFC000000000'),
            'logo' => public_path(config('pdf.company.logo_path', 'images/logo.png')),
            'website' => config('app.url', 'https://mechaniflux.com'),
        ];
    }
}