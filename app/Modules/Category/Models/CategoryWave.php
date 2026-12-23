<?php

namespace App\Modules\Category\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class CategoryWave extends Model
{
    use HasFactory;

    protected $fillable = [
        'title'
    ];
}
