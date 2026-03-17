<?php

namespace App\Services\Pdf\Generators;

use App\Models\Quotation;
use App\Services\Pdf\Abstracts\BasePdf;

class QuotationPdf extends BasePdf
{
    /**
     * Genera el PDF de la cotización
     */
    public function generate(int $id): self
    {
        $this->data = $this->fetchData($id);
        $this->filename = "Cotizacion_{$this->data['quotation']->folio}.pdf";
        $this->build();
        return $this;
    }

    /**
     * Obtiene los datos de la cotización
     */
    protected function fetchData(int $id): array
    {
        $quotation = Quotation::with([
            'client',
            'clientVehicle',
            'workOrder',
            'items.productVariant',
            'createdBy',
        ])->findOrFail($id);

        // Calcular validez
        $validUntil = $quotation->valid_until;
        $isExpired = now()->greaterThan($validUntil);
        $daysRemaining = $isExpired ? 0 : now()->diffInDays($validUntil);

        return [
            'quotation' => $quotation,
            'company' => $this->getCompanyInfo(),
            'validity' => [
                'valid_until' => $validUntil,
                'is_expired' => $isExpired,
                'days_remaining' => round($daysRemaining),
            ],
            'generatedAt' => now(),
        ];
    }

    /**
     * Retorna el nombre de la vista
     */
    protected function getView(): string
    {
        return 'pdfs.quotations';
    }

    /**
     * Obtiene la información de la empresa
     */
    private function getCompanyInfo(): array
    {
        return [
            'name' => config('pdf.company.name', 'YAMAMOTO SA DE CV'),
            'address' => config('pdf.company.address', 'Dirección de la empresa'),
            'phone' => config('pdf.company.phone', '(000) 000-0000'),
            'email' => config('pdf.company.email', 'contacto@mechaniflux.com'),
            'rfc' => config('pdf.company.rfc', 'RFC000000000'),
            'logo' => public_path(config('pdf.company.logo_path', 'images/logo.png')),
            'website' => config('app.url', 'https://mechaniflux.com'),
        ];
    }
}