<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Calculator extends Model {
    protected $fillable = ['key','name','annual_rate','meta'];
    protected $casts = ['meta'=>'array','annual_rate'=>'float'];
}