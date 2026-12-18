<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyPicture extends Model
{
    protected $fillable = [
        'property_id',
        'path',
        'position',
    ];

    public function property(): BelongsTo{

    return $this->belongsTo(Property::class);
    }
}
