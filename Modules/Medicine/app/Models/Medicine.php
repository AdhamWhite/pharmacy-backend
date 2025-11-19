<?php

namespace Modules\Medicine\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $fillable = ['name', 'price', 'quantity'];
}
