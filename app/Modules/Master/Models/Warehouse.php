<?php

namespace App\Modules\Master\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Warehouse extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'master_warehouses';

    protected $fillable = [
        'code',
        'name',
        'address',
        'status',
        'description',
    ];
}
