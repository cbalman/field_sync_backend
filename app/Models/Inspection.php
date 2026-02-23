<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inspection extends Model
{
    protected $fillable = [
        'local_uuid',
        'asset_id',
        'user_id',
        'form_id',
        'form_version',
        'device_id',
        'form_data',
    ];

    protected $casts = [
        'form_data' => 'array',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mediaFiles()
    {
        return $this->hasMany(MediaFile::class);
    }
}
