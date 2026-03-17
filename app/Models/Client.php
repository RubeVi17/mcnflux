<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Client extends Model
{
    use HasFactory;
    protected $table = 'clients';

    protected $fillable = [
        'id',
        'name',
        'email',
        'phone',
    ];

    public $incrementing = false;
    protected $keyType = 'integer';

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $prefix = 10;
                $last = self::max('id');
                $sequence = $last ? (((int) substr($last, strlen($prefix))) + 1) : 1;
                $model->id = (string) ($prefix . str_pad($sequence, 6, '0', STR_PAD_LEFT));
            }
        });
    }

    public function vehicles()
    {
        return $this->hasMany(ClientVehicle::class, 'client_id', 'id');
    }

    public function quotations()
    {
        return $this->hasMany(Quotation::class, 'client_id', 'id');
    }

    public function workOrders()
    {
        return $this->hasMany(WorkOrder::class, 'client_id', 'id');
    }
}
