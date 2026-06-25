<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DestinationImage extends Model
{
    /** @use HasFactory<\Database\Factories\DestinationImageFactory> */
    use HasFactory;

    protected $fillable = [
        'destination_id',
        'image_url',
        'sort_order'
    ];

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }
}
