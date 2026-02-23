<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MediaFile extends Model
{
    protected $fillable = [
        'local_uuid',
        'inspection_id',
        'field_id',
        'path',
        'url',
        'type',
        'file_size_bytes',
    ];

    public function inspection()
    {
        return $this->belongsTo(Inspection::class);
    }
}
