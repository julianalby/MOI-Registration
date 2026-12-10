<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    // Safe here because only validated data is passed to create()
    protected $guarded = [];
}
