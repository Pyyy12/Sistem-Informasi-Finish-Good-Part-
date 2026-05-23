<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FgChildPart extends Model
{
    protected $fillable = [
        'fg_part',
        'fg_name',
        'child_part',
        'child_name',
        'qty_per_fg',
        'stock_child',
        'minimum_stock',
        'status',
    ];
}