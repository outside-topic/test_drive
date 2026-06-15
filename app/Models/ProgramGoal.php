<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramGoal extends Model
{
    protected $guarded = [];
    
    public function course(){
        return $this->belongsTo(Course::class);
    }
}
