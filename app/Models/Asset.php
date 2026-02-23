<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        'name',
        'type',
        'location',
        'serial_number',
        'description',
        'last_service_at',
    ];

    protected $casts = [
        'last_service_at' => 'datetime',
    ];

    public function inspections()
    {
        return $this->hasMany(Inspection::class);
    }
}
