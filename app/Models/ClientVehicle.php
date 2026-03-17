<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientVehicle extends Model
{
    protected $table = 'client_vehicles';

    protected $fillable = [
        'id',
        'client_id',
        'vehicle_id',
        'brand',
        'model',
        'year',
        'color',
        'plate',
        'vin',
        'mileage',
    ];

    public $incrementing = false;
    protected $keyType = 'integer';

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $prefix = 20;
                $last = self::max('id');
                $sequence = $last ? (((int) substr($last, strlen($prefix))) + 1) : 1;
                $model->id = (string) ($prefix . str_pad($sequence, 6, '0', STR_PAD_LEFT));
            }
        });
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function workOrders()
    {
        return $this->hasMany(WorkOrder::class, 'client_vehicle_id', 'id');
    }

    public function getVehicleNameAttribute()
    {
        return "{$this->brand} {$this->model} ({$this->year})";
    }
}
