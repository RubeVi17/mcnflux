<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    
    protected $fillable = [
        'folio',
        'work_order_id',
        'client_id',
        'client_vehicle_id',
        'notes',
        'total',
        'status',
        'valid_until',
        'approved_at',
        'created_by',
    ];

    protected $casts = [
        'valid_until' => 'date',
        'approved_at' => 'datetime',
    ];

    /**
     * Generar folio automático
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($quotation) {
            if (!$quotation->folio) {
                $quotation->folio = 'COT-' . date('Y') . '-' . str_pad(
                    static::whereYear('created_at', date('Y'))->count() + 1,
                    6,
                    '0',
                    STR_PAD_LEFT
                );
            }

            // Fecha de validez por defecto: 3 días
            if (!$quotation->valid_until) {
                $quotation->valid_until = now()->addDays(3);
            }
        });
    }

    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function clientVehicle()
    {
        return $this->belongsTo(ClientVehicle::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items()
    {
        return $this->hasMany(QuotationItem::class);
    }
}
