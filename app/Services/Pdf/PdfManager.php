<?php

namespace App\Services\Pdf;

use App\Services\Pdf\Generators\QuotationPdf; // ← Verificar que exista
use App\Services\Pdf\Abstracts\BasePdf;

class PdfManager
{
    private const GENERATORS = [
        'quotation' => QuotationPdf::class, // ← Verificar que esté registrado
        'workOrder' => Generators\WorkOrderPdf::class, // ← Verificar que esté registrado
    ];

    public function generate(string $type, int $id): BasePdf
    {
        if (!isset(self::GENERATORS[$type])) {
            throw new \InvalidArgumentException(
                "Tipo de PDF no válido: {$type}"
            );
        }

        $generatorClass = self::GENERATORS[$type];
        $generator = app($generatorClass);

        return $generator->generate($id);
    }
}