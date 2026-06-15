<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationFormApply extends Model
{
    
    protected $guarded = [];

    public function course(){
        return $this->belongsTo(Course::class);
    }

    public function user(){
        return $this->belongsTo(Course::class);
    }

    protected $casts = [
        "user_time" => "datetime",
        "education" => "array"
    ];

}
