<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class WorkOrder extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'client_id',
        'client_vehicle_id',
        'employee_id',
        'description',
        'full_description',
        'started_at',
        'finished_at',
        'status',
        'mileage',
        'notes',
        'diagnosis',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    protected $appends = ['folio'];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(ClientVehicle::class, 'client_vehicle_id', 'id');
    }

    public function items()
    {
        return $this->hasMany(WorkOrderItem::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function quotations()
    {
        return $this->hasMany(Quotation::class);
    }

    public function getFolioAttribute()
    {
        // Formato: OT-YEAR-0001
        return sprintf('OT-%s-%05d', $this->created_at->format('Y'), $this->id);        
    }

    public function scopeForFolio($query, $folio)
    {
        if (preg_match('/OT-(\d{4})-(\d{5})/', $folio, $matches)) {
            $year = $matches[1];
            $id = ltrim($matches[2], '0'); // Eliminar ceros a la izquierda
            return $query->whereYear('created_at', $year)->where('id', $id);
        }
        return $query->whereRaw('0=1'); // No coincide con el formato, devolver vacío
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('work_order_photos')
            ->useDisk('private_media')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/gif'])
            ->withResponsiveImages();

        $this->addMediaCollection('work_order_before')
            ->useDisk('private_media')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/gif'])
            ->withResponsiveImages();
        $this->addMediaCollection('work_order_after')
            ->useDisk('private_media')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/gif'])
            ->withResponsiveImages();
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(200)
            ->height(200)
            ->sharpen(10)
            ->nonQueued(); // ← Esto hace que se genere inmediatamente

        $this->addMediaConversion('preview')
            ->width(800)
            ->height(600)
            ->sharpen(10)
            ->nonQueued();
    }
}
