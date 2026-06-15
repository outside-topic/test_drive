<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    
    protected $guarded = [];

    public function module(){
        return $this->hasMany(Module::class);
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function entryRoute(){
        return $this->hasMany(EntryRoute::class);
    }

    public function entryRequirement(){
        return $this->hasMany(EntryRequirement::class);
    }

    public function programGoal(){
        return $this->hasMany(ProgramGoal::class);
    }

    public function programObjective(){
        return $this->hasMany(ProgramObjective::class);
    }

    public function programOutcome(){
        return $this->hasMany(ProgramOutcome::class);
    }

    public function university(){
        return $this->belongsTo(University::class);
    }

    public function courseMode(){
        return $this->belongsTo(CourseMode::class);
    }

    public function accreditation(){
        return $this->belongsToMany(Accreditation::class);
    }

    public function requestInfoApplication(){
        return $this->hasMany(RequestInfoApplication::class);
    }

    public function applicationFormApply(){
        return $this->hasMany(ApplicationFormApply::class);
    }

    public function registryFormData(){
        return $this->hasMany(RegistryFormData::class);
    }

    public function brochure(){
        return $this->hasOne(CourseBrochure::class);
    }

}
