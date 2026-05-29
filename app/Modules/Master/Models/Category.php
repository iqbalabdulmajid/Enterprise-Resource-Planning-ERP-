<?php

namespace App\Modules\Master\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'master_categories';

    protected $fillable = [
        'code',
        'name',
        'status',
        'description',
    ];
}
