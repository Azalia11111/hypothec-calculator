<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Calculation extends Model {
    protected $fillable = ['type','user_email','params','result'];
    protected $casts = ['params'=>'array','result'=>'array'];
}