<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistryFormData extends Model
{
    protected $guarded = [];

    public function course(){
        return $this->belongsTo(Course::class);
    }

    protected $casts = [
        "user_time" => "datetime"
    ];
}
