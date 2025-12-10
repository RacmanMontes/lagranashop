<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DispenseLog extends Model
{
    protected $fillable = [
        'part_id',
        'buyer_name',
        'address',
        'contact',
        'quantity',
    ];

    public function part()
    {
        return $this->belongsTo(CellphonePart::class, 'part_id');
    }
}
