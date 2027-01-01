<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class gallery extends Model
{
    protected $fillable =
        [
            'product_id',
            'image',
            'name'
        ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(product::class);
    }
}
