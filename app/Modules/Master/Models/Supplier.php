<?php

namespace App\Modules\Master\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'master_suppliers';

    protected $fillable = [
        'code',
        'name',
        'contact',
        'email',
        'phone',
        'address',
        'status',
        'description',
    ];
}
