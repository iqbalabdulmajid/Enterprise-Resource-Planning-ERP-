<?php

namespace App\Modules\Master\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'master_customers';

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
