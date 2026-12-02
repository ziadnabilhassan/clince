<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalHistory extends Model
{
    protected $fillable = ['patient_id', 'diagnosis_name', 'description', 'diagnosis_date'];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }


       public function medicalFiles()
    {
        return $this->hasMany(MedicalFile::class);
    }
}
