<?php

namespace App\Services\Pdf\Abstracts;

use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DomPDF;
use Illuminate\Support\Facades\View;

abstract class BasePdf
{
    /**
     * Instancia del PDF
     */
    protected DomPDF $pdf;

    /**
     * Datos para el PDF
     */
    protected array $data = [];

    /**
     * Configuración del PDF
     */
    protected array $config = [
        'orientation' => 'portrait', // portrait | landscape
        'paper_size' => 'letter', // letter | a4 | legal
        'margin' => [
            'top' => 5,
            'right' => 5,
            'bottom' => 5,
            'left' => 5,
        ],
    ];

    /**
     * Nombre del archivo para descarga
     */
    protected string $filename;

    /**
     * Genera el PDF
     *
     * @param int $id
     * @return self
     */
    abstract public function generate(int $id): self;

    /**
     * Obtiene los datos necesarios de la base de datos
     *
     * @param int $id
     * @return array
     */
    abstract protected function fetchData(int $id): array;

    /**
     * Retorna el nombre de la vista Blade a usar
     *
     * @return string
     */
    abstract protected function getView(): string;

    /**
     * Construye el PDF con los datos y configuración
     *
     * @return self
     */
    protected function build(): self
    {
        // Verificar que la vista existe
        if (!View::exists($this->getView())) {
            throw new \RuntimeException("La vista {$this->getView()} no existe");
        }

        // Crear el PDF
        $this->pdf = Pdf::loadView($this->getView(), $this->data)
            ->setPaper($this->config['paper_size'], $this->config['orientation'])
            ->setOption('margin_top', $this->config['margin']['top'])
            ->setOption('margin_right', $this->config['margin']['right'])
            ->setOption('margin_bottom', $this->config['margin']['bottom'])
            ->setOption('margin_left', $this->config['margin']['left']);

        return $this;
    }

    /**
     * Renderiza el PDF en el navegador
     *
     * @return \Illuminate\Http\Response
     */
    public function stream()
    {
        return $this->pdf->stream($this->filename);
    }

    /**
     * Descarga el PDF
     *
     * @return \Illuminate\Http\Response
     */
    public function download()
    {
        return $this->pdf->download($this->filename);
    }

    /**
     * Guarda el PDF en el storage
     *
     * @param string $path
     * @return bool
     */
    public function save(string $path): bool
    {
        $output = $this->pdf->output();
        return file_put_contents($path, $output) !== false;
    }

    /**
     * Retorna el output del PDF como string
     *
     * @return string
     */
    public function output(): string
    {
        return $this->pdf->output();
    }

    /**
     * Establece el nombre del archivo
     *
     * @param string $filename
     * @return self
     */
    public function setFilename(string $filename): self
    {
        $this->filename = $filename;
        return $this;
    }

    /**
     * Establece la orientación del PDF
     *
     * @param string $orientation portrait | landscape
     * @return self
     */
    public function setOrientation(string $orientation): self
    {
        $this->config['orientation'] = $orientation;
        return $this;
    }

    /**
     * Establece el tamaño del papel
     *
     * @param string $size letter | a4 | legal
     * @return self
     */
    public function setPaperSize(string $size): self
    {
        $this->config['paper_size'] = $size;
        return $this;
    }

    /**
     * Establece los márgenes del PDF
     *
     * @param array $margins ['top' => 10, 'right' => 10, 'bottom' => 10, 'left' => 10]
     * @return self
     */
    public function setMargins(array $margins): self
    {
        $this->config['margin'] = array_merge($this->config['margin'], $margins);
        return $this;
    }

    /**
     * Helper para formatear moneda
     *
     * @param float $amount
     * @return string
     */
    protected function formatCurrency(float $amount): string
    {
        return '$' . number_format($amount, 2, '.', ',');
    }

    /**
     * Helper para formatear fechas
     *
     * @param string|\DateTime $date
     * @param string $format
     * @return string
     */
    protected function formatDate($date, string $format = 'd/m/Y'): string
    {
        if (is_string($date)) {
            $date = new \DateTime($date);
        }

        return $date->format($format);
    }

    /**
     * Helper para formatear fecha y hora
     *
     * @param string|\DateTime $datetime
     * @return string
     */
    protected function formatDateTime($datetime): string
    {
        return $this->formatDate($datetime, 'd/m/Y H:i');
    }
}