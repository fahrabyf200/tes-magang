<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobVacancy extends Model
{
        protected $fillable = ['department_id','title','description','quota'];

    public function department(){
        return $this->belongsTo(Department::class);
    }

    public function applicants(){
        return $this->hasMany(Applicant::class);
    }
}
